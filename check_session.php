<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Function to send JSON response
function sendJsonResponse($data) {
    header('Content-Type: application/json');
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit();
}

// Get all session data
$sessionData = [
    'session_id' => session_id(),
    'session_status' => session_status(),
    'session_vars' => $_SESSION,
    'cookies' => $_COOKIE,
    'server' => [
        'HTTP_COOKIE' => $_SERVER['HTTP_COOKIE'] ?? 'Not set',
        'REQUEST_METHOD' => $_SERVER['REQUEST_METHOD'],
        'PHP_SELF' => $_SERVER['PHP_SELF']
    ]
];

// Check if user is logged in and is admin
$isAdmin = false;
if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $isAdmin = true;
    $sessionData['is_admin'] = true;
    $sessionData['message'] = 'You are logged in as admin';
} else {
    $sessionData['is_admin'] = false;
    $sessionData['message'] = 'You are NOT logged in as admin';
    $sessionData['session_requirements'] = [
        'required_vars' => ['user_id', 'role'],
        'required_role' => 'admin'
    ];
}

// Output the session information
if (isset($_GET['json'])) {
    sendJsonResponse($sessionData);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Session Checker</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; margin: 20px; }
        pre { background: #f4f4f4; padding: 15px; border-radius: 5px; overflow-x: auto; }
        .admin-yes { color: green; font-weight: bold; }
        .admin-no { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Session Information</h1>
    
    <h2>Status: 
        <?php if ($isAdmin): ?>
            <span class="admin-yes">Logged in as Admin</span>
        <?php else: ?>
            <span class="admin-no">Not logged in as Admin</span>
        <?php endif; ?>
    </h2>
    
    <h3>Session Data:</h3>
    <pre><?php print_r($sessionData); ?></pre>
    
    <h3>Check JSON Response:</h3>
    <p><a href="?json=1" target="_blank">View as JSON</a></p>
    
    <h3>Test Links:</h3>
    <ul>
        <li><a href="get_appointments.php" target="_blank">Test get_appointments.php</a></li>
        <li><a href="admin-dashboard.html" target="_blank">Go to Admin Dashboard</a></li>
    </ul>
    
    <h3>How to Fix:</h3>
    <?php if (!$isAdmin): ?>
        <ol>
            <li>Make sure you're logged in through the admin login page</li>
            <li>Check that your login script sets both <code>$_SESSION['user_id']</code> and <code>$_SESSION['role'] = 'admin'</code></li>
            <li>Verify that cookies are enabled in your browser</li>
            <li>Check PHP's session.save_path is writable</li>
        </ol>
    <?php endif; ?>
</body>
</html>
