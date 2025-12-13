<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db_connection.php';

// Function to send JSON response and exit
function sendJsonResponse($success, $message = '', $data = []) {
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if (!empty($data)) {
        $response['data'] = $data;
    }
    
    // Clear any output buffers
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(401);
    sendJsonResponse(false, 'Unauthorized access. Please log in as admin.');
}

// Check if this is a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    sendJsonResponse(false, 'Method not allowed. Use POST.');
}

// Get and validate input data
$appointmentId = $_POST['appointment_id'] ?? null;
$status = $_POST['status'] ?? '';

// Validate required fields
if (empty($appointmentId) || empty($status)) {
    http_response_code(400);
    sendJsonResponse(false, 'Appointment ID and status are required.');
}

// Validate status value
$allowedStatuses = ['Scheduled', 'Completed', 'Cancelled'];
if (!in_array($status, $allowedStatuses)) {
    http_response_code(400);
    sendJsonResponse(false, 'Invalid status value. Allowed values are: ' . implode(', ', $allowedStatuses));
}

try {
    // Prepare the SQL query to update the status
    $tsql = "
        UPDATE appointments 
        SET status = ?,
            updated_at = GETDATE()
        WHERE appointment_id = ?
    ";
    
    $params = [
        $status,
        $appointmentId
    ];
    
    $stmt = sqlsrv_query($conn, $tsql, $params);
    
    if ($stmt === false) {
        $errors = sqlsrv_errors();
        error_log("SQL Server Error: " . print_r($errors, true));
        http_response_code(500);
        sendJsonResponse(false, 'Database error occurred while updating appointment status', [
            'error_details' => $errors,
            'sql_query' => $tsql,
            'parameters' => $params
        ]);
    }
    
    // Check if any rows were affected
    $rowsAffected = sqlsrv_rows_affected($stmt);
    
    if ($rowsAffected === false || $rowsAffected < 1) {
        http_response_code(404);
        sendJsonResponse(false, 'Appointment not found or no changes were made.');
    }
    
    sendJsonResponse(true, 'Appointment status updated successfully', [
        'appointment_id' => $appointmentId,
        'new_status' => $status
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
}
