<?php
session_start();
require_once 'db_connection.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.html');
    exit();
}

// Check users table
$users_tsql = "SELECT * FROM users ORDER BY created_at DESC";
$users_stmt = sqlsrv_query($conn, $users_tsql);
$users = [];
while ($row = sqlsrv_fetch_array($users_stmt, SQLSRV_FETCH_ASSOC)) {
    $users[] = [
        'id' => $row['id'],
        'username' => $row['username'],
        'email' => $row['email'],
        'role' => $row['role'],
        'created_at' => $row['created_at']->format('Y-m-d H:i:s'),
        'last_login' => $row['last_login'] ? $row['last_login']->format('Y-m-d H:i:s') : 'Never'
    ];
}

// Check appointments table
$appointments_tsql = "SELECT a.*, u.username as client_name 
                     FROM appointments a 
                     LEFT JOIN users u ON a.user_id = u.id 
                     ORDER BY a.date DESC, a.time DESC";
$appointments_stmt = sqlsrv_query($conn, $appointments_tsql);
$appointments = [];
while ($row = sqlsrv_fetch_array($appointments_stmt, SQLSRV_FETCH_ASSOC)) {
    $appointments[] = [
        'id' => $row['id'],
        'client_name' => $row['client_name'],
        'service' => $row['service'],
        'date' => $row['date']->format('Y-m-d'),
        'time' => $row['time']->format('H:i'),
        'status' => $row['status'],
        'notes' => $row['notes']
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Check - Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }
        .section {
            margin-bottom: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .status {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.9em;
        }
        .status.completed {
            background: #4CAF50;
            color: white;
        }
        .status.pending {
            background: #2196F3;
            color: white;
        }
        .status.cancelled {
            background: #f44336;
            color: white;
        }
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .back-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Database Check - Admin Panel</h1>
        
        <div class="section">
            <h2>Registered Users</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Last Login</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['id']); ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['role']); ?></td>
                        <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                        <td><?php echo htmlspecialchars($user['last_login']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="section">
            <h2>Appointments</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client Name</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appointment): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($appointment['id']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['client_name']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['service']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['date']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['time']); ?></td>
                        <td><span class="status <?php echo htmlspecialchars($appointment['status']); ?>">
                            <?php echo htmlspecialchars($appointment['status']); ?></span></td>
                        <td><?php echo htmlspecialchars($appointment['notes']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <a href="admin-dashboard.html" class="back-btn">Back to Dashboard</a>
    </div>
</body>
</html>
