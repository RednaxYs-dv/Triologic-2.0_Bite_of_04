<?php
session_start();
require_once 'db_connection.php';

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'Not authorized']);
    exit();
}

// Get all users
$tsql = "SELECT id, username, email, created_at FROM users ORDER BY created_at DESC";
$stmt = sqlsrv_prepare($conn, $tsql);

if(sqlsrv_execute($stmt) === false) {
    die(print_r(sqlsrv_errors(), true));
}

$users = [];
while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $users[] = [
        'id' => $row['id'],
        'username' => $row['username'],
        'email' => $row['email'],
        'created_at' => $row['created_at']->format('Y-m-d H:i:s')
    ];
}

sqlsrv_free_stmt($stmt);

echo json_encode(['success' => true, 'users' => $users]);
