<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start output buffering to prevent any accidental output
ob_start();

session_start();
require_once 'db_connection.php';

// Clear any previous output
ob_clean();

// Set JSON header
header('Content-Type: application/json');

// Function to send JSON response and exit
function sendJsonResponse($success, $message = '', $data = []) {
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if (!empty($data)) {
        $response = array_merge($response, $data);
    }
    
    // Clear any output buffers
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    echo json_encode($response);
    exit();
}

// Get user ID from session
$customer_id = $_SESSION['user_id'] ?? null;
$username = $_SESSION['username'] ?? null;

// Check if user is logged in
if (!$customer_id || !$username) {
    sendJsonResponse(false, 'Please login first');
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(405);
    sendJsonResponse(false, 'Invalid request method');
}

try {
    // Get form data from POST request
    $customer_name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $appointment_date = trim($_POST['date'] ?? '');
    $appointment_time = trim($_POST['time'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    
    // Validate required fields
    if (empty($customer_name)) {
        $customer_name = $username; // Fallback to username if name not provided
    }
    
    if (empty($phone)) {
        sendJsonResponse(false, 'Phone number is required');
    }
    
    if (empty($service)) {
        sendJsonResponse(false, 'Please select a service');
    }
    
    if (empty($appointment_date) || empty($appointment_time)) {
        sendJsonResponse(false, 'Date and time are required');
    }
    
    // Determine amount based on service
    $amount = match($service) {
        'Haircut' => 350,
        'Beard Trim' => 200,
        'Massage' => 500,
        'Full Service' => 700,
        default => 300
    };

    // Prepare and execute the SQL query
    $sql = "INSERT INTO appointments (
                customer_id, 
                username,
                customer_name, 
                phone, 
                service, 
                amount, 
                appointment_date, 
                appointment_time,
                notes,
                status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Scheduled')";
    
    $params = [
        $customer_id,
        $username,
        $customer_name,
        $phone,
        $service,
        $amount,
        $appointment_date,
        $appointment_time,
        $notes
    ];
    
    $stmt = sqlsrv_query($conn, $sql, $params);
    
    if ($stmt === false) {
        $errors = sqlsrv_errors();
        error_log("SQL Server Error: " . print_r($errors, true));
        http_response_code(500);
        sendJsonResponse(false, 'Database error occurred while booking appointment', [
            'error_details' => $errors,
            'sql_query' => $sql,
            'parameters' => $params
        ]);
    }

    // Get the inserted appointment ID
    $sql = "SELECT SCOPE_IDENTITY() AS appointment_id";
    $stmt = sqlsrv_query($conn, $sql);
    
    $appointment_id = null;
    if ($stmt !== false) {
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        $appointment_id = $row['appointment_id'] ?? null;
    }

    sendJsonResponse(true, 'Appointment booked successfully', [
        'appointment_id' => $appointment_id,
        'details' => [
            'service' => $service,
            'date' => $appointment_date,
            'time' => $appointment_time,
            'amount' => $amount
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Exception: " . $e->getMessage());
    http_response_code(500);
    sendJsonResponse(false, 'An error occurred while processing your request', [
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
} finally {
    // Clean up resources
    if (isset($stmt) && $stmt !== false) {
        sqlsrv_free_stmt($stmt);
    }
    if (isset($conn) && $conn) {
        sqlsrv_close($conn);
    }
    // Ensure no output after this point
    ob_end_flush();
}