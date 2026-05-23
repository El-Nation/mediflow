<?php
/**
 * Mediflow — Medication Administration Records API
 * php/mar.php
 */

require_once 'session_helper.php';
header('Content-Type: application/json');

if (empty($_SESSION['loggedIn'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

require_once 'db.php';

$role  = $_SESSION['role'];
$actor = $_SESSION['name'];
$body  = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $body['action'] ?? $_GET['action'] ?? '';

/**
 * Automatically marks Scheduled doses as 'Gap' if they are overdue by more than 1 hour.
 */
function detectGaps($pdo) {
    // Mark as Gap if scheduled_for is more than 1 hour ago and status is still 'Scheduled'
    $stmt = $pdo->prepare("UPDATE mar_records SET status = 'Gap' WHERE status = 'Scheduled' AND scheduled_for < DATE_SUB(NOW(), INTERVAL 1 HOUR)");
    $stmt->execute();
}

try {
    switch ($action) {

        case 'list_mar':
            detectGaps($pdo);
            $stmt = $pdo->query("SELECT id, patient_name as patient, drug, dosage, time, prescribed_by as prescribedBy, administered_by as administeredBy, status, administered_at as administeredAt, reason, scheduled_for as scheduledFor FROM mar_records ORDER BY scheduled_for ASC, created_at DESC");
            echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
            break;

        case 'create_mar':
            $required = ['patient_name', 'drug', 'dosage', 'time', 'scheduled_for'];
            foreach ($required as $f) {
                if (empty($body[$f])) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => "Field '$f' is required."]);
                    exit;
                }
            }
            
            $sql = "INSERT INTO mar_records (patient_name, drug, dosage, time, prescribed_by, status, scheduled_for) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                htmlspecialchars($body['patient_name']),
                htmlspecialchars($body['drug']),
                htmlspecialchars($body['dosage']),
                htmlspecialchars($body['time']),
                $body['prescribed_by'] ?? $actor,
                'Scheduled',
                $body['scheduled_for']
            ]);
            
            echo json_encode(['success' => true, 'message' => 'Manual MAR entry added.']);
            break;

        case 'update_mar':
            if (empty($body['id']) || empty($body['status'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'MAR record ID and status are required.']);
                exit;
            }
            
            $status = $body['status'];
            $reason = htmlspecialchars($body['reason'] ?? '');
            
            $sql = "UPDATE mar_records SET status=?, reason=?, administered_by=?, administered_at=NOW() WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$status, $reason, $actor, $body['id']]);
            
            echo json_encode(['success' => true, 'message' => "Medication status updated to $status."]);
            break;

        case 'list_audit':
            if ($role !== 'admin') {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Audit log access restricted.']);
                exit;
            }
            $stmt = $pdo->query("SELECT id, type, text, created_at as timestamp FROM audit_logs ORDER BY created_at DESC");
            echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
            break;

        case 'add_audit':
            $required = ['type', 'text'];
            foreach ($required as $f) {
                if (empty($body[$f])) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => "Field '$f' is required."]);
                    exit;
                }
            }
            $stmt = $pdo->prepare("INSERT INTO audit_logs (type, text) VALUES (?, ?)");
            $stmt->execute([
                htmlspecialchars($body['type']),
                $body['text']
            ]);
            echo json_encode(['success' => true, 'message' => 'Audit entry logged.']);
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
