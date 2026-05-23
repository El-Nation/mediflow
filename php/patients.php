<?php
/**
 * Mediflow — Patients Management API
 * php/patients.php
 */

require_once 'session_helper.php';
header('Content-Type: application/json');

// ── AUTH GUARD ──
if (empty($_SESSION['loggedIn'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Please log in.']);
    exit;
}

require_once 'db.php';

$role   = $_SESSION['role'];
$actor  = $_SESSION['name'];
$body   = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $body['action'] ?? $_GET['action'] ?? '';

/**
 * Generates Scheduled MAR entries for a patient for the next 48 hours.
 */
function generateScheduledMAR($pdo, $patientName, $medsStr, $timesArr, $prescribedBy) {
    if (empty($medsStr) || empty($timesArr)) return;

    // Split meds by comma
    $meds = array_map('trim', explode(',', $medsStr));
    
    // We'll generate for today and tomorrow
    $dates = [date('Y-m-d'), date('Y-m-d', strtotime('+1 day'))];

    $stmt = $pdo->prepare("INSERT IGNORE INTO mar_records (patient_name, drug, dosage, time, prescribed_by, status, scheduled_for) VALUES (?, ?, ?, ?, ?, 'Scheduled', ?)");

    foreach ($dates as $date) {
        foreach ($timesArr as $time) {
            // Parse time string (e.g., "8:00 AM") into a 24-hour format for the DATETIME column
            $timestamp = strtotime("$date $time");
            if (!$timestamp) continue;
            $scheduledFor = date('Y-m-d H:i:s', $timestamp);

            foreach ($meds as $drug) {
                // For demo, we split drug into drug and dosage if it's like "Amlodipine 5mg"
                $parts = explode(' ', $drug);
                $dName = $parts[0];
                $dDose = isset($parts[1]) ? $parts[1] : 'As prescribed';
                
                $stmt->execute([
                    $patientName,
                    $dName,
                    $dDose,
                    $time,
                    $prescribedBy,
                    $scheduledFor
                ]);
            }
        }
    }
}

try {
    switch ($action) {

        case 'list':
            $stmt = $pdo->query("SELECT * FROM patients ORDER BY created_at DESC");
            $patients = $stmt->fetchAll();
            foreach ($patients as &$p) {
                $p['times'] = json_decode($p['times'] ?? '[]', true);
            }
            echo json_encode(['success' => true, 'data' => $patients]);
            break;

        case 'create':
            $required = ['name', 'dob', 'address', 'email', 'reason'];
            foreach ($required as $field) {
                if (empty($body[$field])) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => "Field '$field' is required."]);
                    exit;
                }
            }
            
            $name = htmlspecialchars($body['name']);
            $meds = htmlspecialchars($body['meds'] ?? '');
            $times = $body['times'] ?? [];

            $sql = "INSERT INTO patients (name, dob, address, email, reason, history, allergies, meds, times, kin_name, kin_info, created_by, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name,
                $body['dob'],
                htmlspecialchars($body['address']),
                filter_var($body['email'], FILTER_SANITIZE_EMAIL),
                htmlspecialchars($body['reason']),
                htmlspecialchars($body['history'] ?? ''),
                htmlspecialchars($body['allergies'] ?? ''),
                $meds,
                json_encode($times),
                htmlspecialchars($body['kinName'] ?? ''),
                htmlspecialchars($body['kinInfo'] ?? ''),
                $actor,
                'Admitted'
            ]);
            
            // Generate MAR schedule
            generateScheduledMAR($pdo, $name, $meds, $times, $actor);

            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId(), 'message' => 'Patient created and MAR scheduled.']);
            break;

        case 'update':
            if (empty($body['id'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Patient ID is required for update.']);
                exit;
            }
            
            $name = htmlspecialchars($body['name']);
            $meds = htmlspecialchars($body['meds'] ?? '');
            $times = $body['times'] ?? [];

            $sql = "UPDATE patients SET name=?, dob=?, address=?, email=?, reason=?, history=?, allergies=?, meds=?, times=?, kin_name=?, kin_info=?, status=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name,
                $body['dob'],
                htmlspecialchars($body['address']),
                filter_var($body['email'], FILTER_SANITIZE_EMAIL),
                htmlspecialchars($body['reason']),
                htmlspecialchars($body['history'] ?? ''),
                htmlspecialchars($body['allergies'] ?? ''),
                $meds,
                json_encode($times),
                htmlspecialchars($body['kinName'] ?? ''),
                htmlspecialchars($body['kinInfo'] ?? ''),
                $body['status'] ?? 'Admitted',
                $body['id']
            ]);

            // Regenerate MAR schedule for the new meds/times
            generateScheduledMAR($pdo, $name, $meds, $times, $actor);

            echo json_encode(['success' => true, 'message' => 'Patient record and MAR updated.']);
            break;

        case 'delete':
            if ($role === 'nurse') {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Nurses are not permitted to delete patient records.']);
                exit;
            }
            if (empty($body['id'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Patient ID is required for deletion.']);
                exit;
            }
            
            // Optionally delete MAR records for this patient
            $stmt = $pdo->prepare("SELECT name FROM patients WHERE id = ?");
            $stmt->execute([$body['id']]);
            $p = $stmt->fetch();
            if ($p) {
                $pdo->prepare("DELETE FROM mar_records WHERE patient_name = ? AND status = 'Scheduled'")->execute([$p['name']]);
            }

            $stmt = $pdo->prepare("DELETE FROM patients WHERE id = ?");
            $stmt->execute([$body['id']]);
            echo json_encode(['success' => true, 'message' => 'Patient record deleted.']);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Unknown action.']);
            break;
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
