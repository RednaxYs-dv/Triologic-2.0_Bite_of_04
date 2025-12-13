<?php
$serverName = "DALANDAN";
$database = "TRIOLOGICS";
$uid = ""; // If using Windows Authentication, leave empty
$pwd = ""; // If using Windows Authentication, leave empty

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// First, try to connect without specifying database
$connection = [
    "Database" => "master", // Connect to master database first
    "Uid" => $uid,
    "Pwd" => $pwd,
    "ConnectionPooling" => "1"
];

$conn = sqlsrv_connect($serverName, $connection);
if(!$conn) {
    die("Connection failed: " . print_r(sqlsrv_errors(), true));
}

// Create database if it doesn't exist
$tsql = "IF NOT EXISTS (SELECT name FROM sys.databases WHERE name = N'$database')
BEGIN
    CREATE DATABASE $database;
END";

$stmt = sqlsrv_query($conn, $tsql);
if($stmt === false) {
    die("Could not create database: " . print_r(sqlsrv_errors(), true));
}

// Switch to our database
$sql = "USE $database";
$stmt = sqlsrv_query($conn, $sql);
if ($stmt === false) {
    die("Failed to switch database: " . print_r(sqlsrv_errors(), true));
}

// Create users table if it doesn't exist
$tsql = "IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'[dbo].[users]') AND type in (N'U'))
BEGIN
    CREATE TABLE [dbo].[users] (
        [id] INT IDENTITY(1,1) PRIMARY KEY,
        [username] NVARCHAR(50) NOT NULL UNIQUE,
        [email] NVARCHAR(100) NOT NULL UNIQUE,
        [password] NVARCHAR(255) NOT NULL,
        [full_name] NVARCHAR(100) NOT NULL,
        [role] NVARCHAR(20) DEFAULT 'user',
        [created_at] DATETIME DEFAULT GETDATE()
    )
END";

$stmt = sqlsrv_query($conn, $tsql);
if($stmt === false) {
    die("Could not create users table: " . print_r(sqlsrv_errors(), true));
}

// Create an admin user if none exists
$tsql = "IF NOT EXISTS (SELECT * FROM users WHERE role = 'admin')
BEGIN
    INSERT INTO users (username, email, password, full_name, role) 
    VALUES ('admin', 'admin@trilogic.com', ?, 'System Administrator', 'admin')
END";

$admin_password = password_hash("admin123", PASSWORD_DEFAULT);
$stmt = sqlsrv_prepare($conn, $tsql, array(&$admin_password));
if(sqlsrv_execute($stmt) === false) {
    die("Could not create admin user: " . print_r(sqlsrv_errors(), true));
}

// Check if appointments table exists
$sql = "IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'[dbo].[appointments]') AND type in (N'U'))
BEGIN
    CREATE TABLE appointments (
        appointment_id INT IDENTITY(1,1) PRIMARY KEY,
        customer_id INT NOT NULL,
        employee_id INT NOT NULL,
        service_id INT NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        payment_date DATETIME,
        appointment_date DATETIME NOT NULL
    )
END";

$stmt = sqlsrv_query($conn, $sql);
if ($stmt === false) {
    die("Failed to create appointments table: " . print_r(sqlsrv_errors(), true));
}

// Function to close the connection
function closeConnection() {
    global $conn;
    if($conn) {
        sqlsrv_close($conn);
    }
}

register_shutdown_function('closeConnection');
?>
