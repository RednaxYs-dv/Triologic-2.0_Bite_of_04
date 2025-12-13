<?php
session_start();
require_once 'db_connection.php';

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Hardcoded admin credentials
$admin_username = 'admin';
$admin_password = 'admin123';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate input
    $errors = [];

    if (empty($username)) {
        $errors[] = "Username is required";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    }

    if (!empty($errors)) {
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit();
    }

    try {
        // Check for admin login first
        if ($username === $admin_username && $password === $admin_password) {
            // Create admin session
            $_SESSION['user_id'] = 0; // Special ID for admin
            $_SESSION['username'] = 'admin';
            $_SESSION['role'] = 'admin';
            $_SESSION['isAdmin'] = true;
            
            // Set session cookie with secure parameters
            $sessionParams = session_get_cookie_params();
            setcookie(
                session_name(),
                session_id(),
                [
                    'expires' => time() + (86400 * 30), // 30 days
                    'path' => '/',
                    'domain' => $sessionParams['domain'],
                    'secure' => isset($_SERVER['HTTPS']),
                    'httponly' => true,
                    'samesite' => 'Strict'
                ]
            );
            
            echo json_encode([
                'success' => true, 
                'isAdmin' => true,
                'redirect' => 'admin-dashboard.html'
            ]);
            exit();
        }
        
        // Regular user login
        $tsql = "SELECT * FROM users WHERE username = ? OR email = ?";
        $params = array(&$username, &$username);
        $stmt = sqlsrv_prepare($conn, $tsql, $params);
        
        if (!$stmt || sqlsrv_execute($stmt) === false) {
            throw new Exception("Database error: " . print_r(sqlsrv_errors(), true));
        }

        $user = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Create regular user session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = 'user';
            $_SESSION['isAdmin'] = false;
            
            // Set session cookie with secure parameters
            $sessionParams = session_get_cookie_params();
            setcookie(
                session_name(),
                session_id(),
                [
                    'expires' => time() + (86400 * 30), // 30 days
                    'path' => '/',
                    'domain' => $sessionParams['domain'],
                    'secure' => isset($_SERVER['HTTPS']),
                    'httponly' => true,
                    'samesite' => 'Strict'
                ]
            );
            
            echo json_encode([
                'success' => true,
                'isAdmin' => false,
                'username' => $user['username'] // Send back the username
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'errors' => ['Invalid username or password']
            ]);
        }
        
    } catch (Exception $e) {
        error_log("Login Error: " . $e->getMessage());
        echo json_encode([
            'success' => false, 
            'errors' => ['An error occurred during login. Please try again.']
        ]);
    }
    
    exit();
}

// If not a POST request, return error
echo json_encode([
    'success' => false, 
    'errors' => ['Invalid request method']
]);
?>