<?php
session_start();
require_once 'db_connection.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized access']);
    exit();
}

header('Content-Type: application/json');

// Get total users
$tsql = "SELECT COUNT(*) as total_users FROM users";
$stmt = sqlsrv_query($conn, $tsql);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
$total_users = $result['total_users'];

// Get active users (logged in)
$tsql = "SELECT COUNT(*) as active_users FROM users WHERE last_login IS NOT NULL";
$stmt = sqlsrv_query($conn, $tsql);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
$active_users = $result['active_users'];

// Get users by role
$tsql = "SELECT role, COUNT(*) as count FROM users GROUP BY role";
$stmt = sqlsrv_query($conn, $tsql);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$users_by_role = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $users_by_role[] = [
        'role' => $row['role'],
        'count' => $row['count']
    ];
}

// Prepare response
$response = [
    'success' => true,
    'total_users' => $total_users,
    'active_users' => $active_users,
    'users_by_role' => $users_by_role
];

echo json_encode($response);
?>
