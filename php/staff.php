<?php
/**
 * Mediflow — Staff Management API
 * php/staff.php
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

// ── PERMISSION HELPERS ──
function requireRole($allowed, $role) {
    if (!in_array($role, $allowed)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'You do not have permission to perform this action.']);
        exit;
    }
}

try {
    switch ($action) {

        // ── NURSES ──
        case 'list_nurses':
            $stmt = $pdo->prepare("SELECT id, name, role, staff_id as staffId, email, phone, specialty_dept as dept, qualification as qual, experience as exp, username, status FROM users WHERE role = 'nurse'");
            $stmt->execute();
            echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
            break;

        case 'create_nurse':
            requireRole(['admin', 'doctor'], $role);
            $required = ['name', 'staffId', 'email', 'phone', 'dept', 'qual', 'exp', 'username', 'password'];
            foreach ($required as $f) {
                if (empty($body[$f])) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => "Field '$f' is required."]);
                    exit;
                }
            }
            
            $status = htmlspecialchars($body['status'] ?? 'On Duty');
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role, name, staff_id, email, phone, specialty_dept, qualification, experience, status) VALUES (?, ?, 'nurse', ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                htmlspecialchars($body['username']),
                password_hash($body['password'], PASSWORD_BCRYPT),
                htmlspecialchars($body['name']),
                htmlspecialchars($body['staffId']),
                filter_var($body['email'], FILTER_SANITIZE_EMAIL),
                htmlspecialchars($body['phone']),
                htmlspecialchars($body['dept']),
                htmlspecialchars($body['qual']),
                (int)$body['exp'],
                $status
            ]);
            echo json_encode(['success' => true, 'message' => 'Nurse profile created.']);
            break;

        case 'toggle_nurse':
            requireRole(['admin', 'doctor'], $role);
            if (empty($body['id'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Nurse ID required.']);
                exit;
            }
            $stmt = $pdo->prepare("UPDATE users SET status = IF(status='On Duty','Off Duty','On Duty') WHERE id = ? AND role = 'nurse'");
            $stmt->execute([$body['id']]);
            echo json_encode(['success' => true, 'message' => 'Nurse status toggled.']);
            break;

        case 'delete_nurse':
            requireRole(['admin'], $role);
            if (empty($body['id'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Nurse ID required.']);
                exit;
            }
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'nurse'");
            $stmt->execute([$body['id']]);
            echo json_encode(['success' => true, 'message' => 'Nurse profile removed.']);
            break;

        // ── DOCTORS ──
        case 'list_doctors':
            $stmt = $pdo->prepare("SELECT id, name, role, staff_id as staffId, email, phone, specialty_dept as spec, license_no as lic, experience as exp, username, status FROM users WHERE role = 'doctor'");
            $stmt->execute();
            echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
            break;

        case 'create_doctor':
            requireRole(['admin'], $role);
            $required = ['name', 'staffId', 'email', 'phone', 'spec', 'lic', 'exp', 'username', 'password'];
            foreach ($required as $f) {
                if (empty($body[$f])) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => "Field '$f' is required."]);
                    exit;
                }
            }
            
            $status = htmlspecialchars($body['status'] ?? 'Active');
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role, name, staff_id, email, phone, specialty_dept, license_no, experience, status) VALUES (?, ?, 'doctor', ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                htmlspecialchars($body['username']),
                password_hash($body['password'], PASSWORD_BCRYPT),
                htmlspecialchars($body['name']),
                htmlspecialchars($body['staffId']),
                filter_var($body['email'], FILTER_SANITIZE_EMAIL),
                htmlspecialchars($body['phone']),
                htmlspecialchars($body['spec']),
                htmlspecialchars($body['lic']),
                (int)$body['exp'],
                $status
            ]);
            echo json_encode(['success' => true, 'message' => 'Doctor profile created.']);
            break;

        case 'delete_doctor':
            requireRole(['admin'], $role);
            if (empty($body['id'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Doctor ID required.']);
                exit;
            }
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'doctor'");
            $stmt->execute([$body['id']]);
            echo json_encode(['success' => true, 'message' => 'Doctor profile removed.']);
            break;

        case 'get_profile':
            $stmt = $pdo->prepare("SELECT name, email, phone FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['userId'] ?? 0]);
            echo json_encode(['success' => true, 'data' => $stmt->fetch()]);
            break;

        case 'update_profile':
            if (empty($body['name']) || empty($body['email'])) {
                echo json_encode(['success' => false, 'message' => 'Name and email are required.']);
                exit;
            }
            $sql = "UPDATE users SET name = ?, email = ?, phone = ?";
            $params = [
                htmlspecialchars($body['name']),
                filter_var($body['email'], FILTER_SANITIZE_EMAIL),
                htmlspecialchars($body['phone'] ?? '')
            ];
            if (!empty($body['password'])) {
                $sql .= ", password = ?";
                $params[] = password_hash($body['password'], PASSWORD_BCRYPT);
            }
            $sql .= " WHERE id = ?";
            $params[] = $_SESSION['userId'] ?? 0;
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            
            $_SESSION['name'] = $body['name']; // Update session name for immediate UI feedback
            echo json_encode(['success' => true, 'message' => 'Profile updated successfully.']);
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
