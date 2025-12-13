<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

$host = "localhost";
$dbname = "TRIOLOGIC";
$user = "rootvv";
$pass = "";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

// Handle delete requests
if (isset($_GET['delete_client'])) {
    $client_id = intval($_GET['delete_client']);
    $conn->query("DELETE FROM clients WHERE id=$client_id");
    header("Location: admin-dashboard.php");
    exit;
}

if (isset($_GET['delete_appointment'])) {
    $appointment_id = intval($_GET['delete_appointment']);
    $conn->query("DELETE FROM appointments WHERE id=$appointment_id");
    header("Location: admin-dashboard.php");
    exit;
}

// Fetch clients
$clients_sql = "SELECT * FROM clients ORDER BY created_at DESC";
$clients_result = $conn->query($clients_sql);

// Fetch appointments with client username joined
$appointments_sql = "SELECT a.*, c.username FROM appointments a JOIN clients c ON a.client_id = c.id ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$appointments_result = $conn->query($appointments_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        table { border-collapse: collapse; width: 90%; margin-bottom: 40px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        th { background-color: #eee; }
        a.delete { color: red; }
    </style>
</head>
<body>
<h1>Welcome, <?=htmlspecialchars($_SESSION['admin_username'])?></h1>
<p><a href="admin-logout.php">Logout</a></p>

<h2>Clients</h2>
<table>
    <thead>
        <tr><th>ID</th><th>Username</th><th>Email</th><th>Registered At</th><th>Action</th></tr>
    </thead>
    <tbody>
        <?php if ($clients_result->num_rows > 0): ?>
            <?php while ($client = $clients_result->fetch_assoc()): ?>
            <tr>
                <td><?= $client['id'] ?></td>
                <td><?= htmlspecialchars($client['username']) ?></td>
                <td><?= htmlspecialchars($client['email']) ?></td>
                <td><?= $client['created_at'] ?></td>
                <td><a class="delete" href="?delete_client=<?= $client['id'] ?>" onclick="return confirm('Delete this client? All appointments will be deleted too.');">Delete</a></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">No clients registered.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<h2>Appointments</h2>
<table>
    <thead>
        <tr><th>ID</th><th>Client</th><th>Haircut Type</th><th>Date</th><th>Time</th><th>Payment (₱)</th><th>Booked At</th><th>Action</th></tr>
    </thead>
    <tbody>
        <?php if ($appointments_result->num_rows > 0): ?>
            <?php while ($app = $appointments_result->fetch_assoc()): ?>
            <tr>
                <td><?= $app['id'] ?></td>
                <td><?= htmlspecialchars($app['username']) ?></td>
                <td><?= htmlspecialchars($app['haircut_type']) ?></td>
                <td><?= $app['appointment_date'] ?></td>
                <td><?= $app['appointment_time'] ?></td>
                <td><?= number_format($app['payment'], 2) ?></td>
                <td><?= $app['created_at'] ?></td>
                <td><a class="delete" href="?delete_appointment=<?= $app['id'] ?>" onclick="return confirm('Delete this appointment?');">Delete</a></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8">No appointments booked.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>

<?php $conn->close(); ?>
