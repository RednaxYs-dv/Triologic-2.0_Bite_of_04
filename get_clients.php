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

// Get all clients with their service history
$tsql = "
    SELECT 
        u.id as user_id,
        u.username,
        u.email,
        u.created_at,
        u.last_login,
        u.role,
        (
            SELECT COUNT(*) 
            FROM appointments a 
            WHERE a.user_id = u.id
        ) as total_appointments,
        (
            SELECT COUNT(*) 
            FROM appointments a 
            WHERE a.user_id = u.id AND a.status = 'completed'
        ) as completed_appointments
    FROM users u
    WHERE u.role = 'user'
    ORDER BY u.created_at DESC
";

$stmt = sqlsrv_query($conn, $tsql);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$clients = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $client = [
        'id' => $row['user_id'],
        'username' => $row['username'],
        'email' => $row['email'],
        'created_at' => $row['created_at']->format('Y-m-d H:i:s'),
        'last_login' => $row['last_login'] ? $row['last_login']->format('Y-m-d H:i:s') : null,
        'total_appointments' => $row['total_appointments'],
        'completed_appointments' => $row['completed_appointments']
    ];

    // Get recent appointments for this client
    $appointments_tsql = "
        SELECT 
            a.id as appointment_id,
            a.service,
            a.date,
            a.time,
            a.status,
            a.notes
        FROM appointments a
        WHERE a.user_id = ?
        ORDER BY a.date DESC, a.time DESC
        LIMIT 5
    ";

    $appointments_stmt = sqlsrv_prepare($conn, $appointments_tsql, array(&$row['user_id']));
    if ($appointments_stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if (sqlsrv_execute($appointments_stmt) === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $appointments = [];
    while ($appointment = sqlsrv_fetch_array($appointments_stmt, SQLSRV_FETCH_ASSOC)) {
        $appointments[] = [
            'id' => $appointment['appointment_id'],
            'service' => $appointment['service'],
            'date' => $appointment['date']->format('Y-m-d'),
            'time' => $appointment['time']->format('H:i'),
            'status' => $appointment['status'],
            'notes' => $appointment['notes']
        ];
    }

    $client['recent_appointments'] = $appointments;
    $clients[] = $client;
}

// Prepare response
$response = [
    'success' => true,
    'clients' => $clients
];

echo json_encode($response);
?>
