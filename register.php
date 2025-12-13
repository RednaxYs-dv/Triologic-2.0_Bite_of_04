<?php
session_start();
require_once 'db_connection.php';

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Verify database connection and table
$tsql = "SELECT * FROM users WHERE 1=0"; // This will check if the table exists
$stmt = sqlsrv_query($conn, $tsql);
if($stmt === false) {
    die(json_encode(['success' => false, 'errors' => ['Database connection failed: ' . print_r(sqlsrv_errors(), true)]]) . print_r(sqlsrv_errors(), true));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Debugging - show received data
    error_log("Received registration data: username=$username, email=$email");

    // Validate input
    $errors = [];

    if (empty($username)) {
        $errors[] = "Username is required";
    }

    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long";
    }

    if (!empty($errors)) {
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit();
    }

    // Check if username or email already exists
    $tsql = "SELECT * FROM users WHERE email = ? OR username = ?";
    $stmt = sqlsrv_prepare($conn, $tsql, array(&$email, &$username));
    
    if(sqlsrv_execute($stmt) === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    if ($result) {
        error_log("Existing user found: username=" . $result['username'] . ", email=" . $result['email']);
        if ($result['email'] === $email) {
            $errors[] = "Email already registered";
        }
        if ($result['username'] === $username) {
            $errors[] = "Username already taken";
        }
    }

    if (!empty($errors)) {
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user with default full_name and get ID
    $tsql = "INSERT INTO users (username, email, password, full_name, created_at) 
             OUTPUT INSERTED.id 
             VALUES (?,?,?,?,GETDATE())";
    $stmt = sqlsrv_prepare($conn, $tsql, array(&$username, &$email, &$hashed_password, &$username));
    
    if(sqlsrv_execute($stmt) === false) {
        $errors = sqlsrv_errors();
        error_log("SQL Error: " . print_r($errors, true));
        echo json_encode(['success' => false, 'errors' => ['Database error occurred']]);
        die(print_r($errors, true));
    }

    // Get the inserted ID
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    if (!$row) {
        error_log("No ID returned after insert");
        echo json_encode(['success' => false, 'errors' => ['Failed to get user ID']]);
        exit();
    }
    
    $user_id = $row['id'];
    
    // Create session for new user
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;

    echo json_encode([
        'success' => true,
        'message' => 'Registration successful! Your credentials are:
        Username: ' . $username . '
        Password: ' . $password,
        'user' => [
            'id' => $user_id,
            'username' => $username
        ]
    ]);

    sqlsrv_free_stmt($stmt);
    exit();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// On success
echo json_encode(['success' => true, 'message' => 'Registration successful']);

// On failure
echo json_encode(['success' => false, 'message' => 'Error message']);
?>
