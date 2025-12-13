<?php
// We need the client to be logged in for this, but for simplicity, we'll identify client by username on form (or you can build login later)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = "localhost";
    $dbname = "barbershop";
    $user = "root";
    $pass = "";

    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        die("DB Connection failed: " . $conn->connect_error);
    }

    $client_username = $conn->real_escape_string($_POST['client_username']);
    $haircut_type = $conn->real_escape_string($_POST['haircut_type']);
    $appointment_date = $conn->real_escape_string($_POST['appointment_date']);
    $appointment_time = $conn->real_escape_string($_POST['appointment_time']);
    $payment = floatval($_POST['payment']);

    // Find client ID by username
    $client_sql = "SELECT id FROM clients WHERE username='$client_username' LIMIT 1";
    $res = $conn->query($client_sql);

    if ($res->num_rows === 1) {
        $client = $res->fetch_assoc();
        $client_id = $client['id'];

        // Insert appointment
        $insert_sql = "INSERT INTO appointments (client_id, haircut_type, appointment_date, appointment_time, payment) 
                       VALUES ($client_id, '$haircut_type', '$appointment_date', '$appointment_time', $payment)";
        if ($conn->query($insert_sql) === TRUE) {
            $success = "Appointment booked successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }

    } else {
        $error = "Client not found. Please register first.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
</head>
<body>
<h2>Book Appointment</h2>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
<form method="post" action="">
    <label>Your Username: <input type="text" name="client_username" required></label><br><br>
    <label>Haircut Type: <input type="text" name="haircut_type" required></label><br><br>
    <label>Appointment Date: <input type="date" name="appointment_date" required></label><br><br>
    <label>Appointment Time: <input type="time" name="appointment_time" required></label><br><br>
    <label>Payment (₱): <input type="number" step="0.01" name="payment" required></label><br><br>
    <button type="submit">Book</button>
</form>
</body>
</html>
