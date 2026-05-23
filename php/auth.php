<?php
/**
 * Mediflow — Authentication API
 * php/auth.php
 *
 * In production, replace the $users array with a real database (e.g. PDO/MySQL).
 * Start session at the top of every PHP page that requires authentication.
 */

require_once 'session_helper.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'db.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // ── LOGIN ──
    case 'login':
        $body     = json_decode(file_get_contents('php://input'), true);
        $username = trim($body['username'] ?? '');
        $password = $body['password'] ?? '';

        if (!$username || !$password) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Username and password are required.']);
            exit;
        }

        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password'])) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Invalid credentials.']);
                exit;
            }

            // Store session
            $_SESSION['userId']   = $user['id'];
            $_SESSION['user']     = $user['username'];
            $_SESSION['role']     = $user['role'];
            $_SESSION['name']     = $user['name'];
            $_SESSION['staffId']  = $user['staff_id'];
            $_SESSION['loggedIn'] = true;

            echo json_encode([
                'success'  => true,
                'sid'      => session_id(),
                'role'     => $user['role'],
                'name'     => $user['name'],
                'initials' => $user['initials'],
                'staffId'  => $user['staff_id'],
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    // ── LOGOUT ──
    case 'logout':
        session_destroy();
        echo json_encode(['success' => true, 'message' => 'Logged out successfully.']);
        break;

    // ── CHECK SESSION ──
    case 'check':
        if (!empty($_SESSION['loggedIn'])) {
            echo json_encode([
                'loggedIn' => true,
                'role'     => $_SESSION['role'],
                'name'     => $_SESSION['name'],
            ]);
        } else {
            echo json_encode(['loggedIn' => false]);
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Unknown action.']);
        break;
}
