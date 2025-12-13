<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = "localhost";
    $dbname = "barbershop";
    $user = "root";
    $pass = "";

    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        die("DB Connection failed: " . $conn->connect_error);
    }

    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check existing username or email
    $check_sql = "SELECT * FROM clients WHERE username='$username' OR email='$email'";
    $res = $conn->query($check_sql);

    if ($res->num_rows > 0) {
        $error = "Username or email already exists.";
    } else {
        $insert_sql = "INSERT INTO clients (username, email, password) VALUES ('$username', '$email', '$password')";
        if ($conn->query($insert_sql) === TRUE) {
            $success = "Registration successful!";
        } else {
            $error = "Error: " . $conn->error;
        }
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Client Registration</title>
</head>
<body>
<h2>Client Registration</h2>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
<form method="post" action="">
    <label>Username: <input type="text" name="username" required></label><br><br>
    <label>Email: <input type="email" name="email" required></label><br><br>
    <label>Password: <input type="password" name="password" required></label><br><br>
    <button type="submit">Register</button>
</form>
</body>
</html>
