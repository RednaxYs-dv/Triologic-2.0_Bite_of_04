<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
require_once 'db_connection.php';

// Function to send JSON response
function sendJsonResponse($success, $message = '', $data = []) {
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if (!empty($data)) {
        $response['data'] = $data;
    }
    
    // Add debug info in development
    if (!empty($GLOBALS['debug_info'])) {
        $response['debug'] = $GLOBALS['debug_info'];
    }
    
    // Clear any output buffers
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    header('Content-Type: application/json');
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit();
}

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    $debug = [
        'session' => $_SESSION,
        'server' => $_SERVER
    ];
    error_log("Unauthorized access attempt: " . print_r($debug, true));
    http_response_code(401);
    sendJsonResponse(false, 'Unauthorized access. Please log in as admin.');
}

try {
    // Enable detailed error reporting
    $GLOBALS['debug_info'] = [];
    $GLOBALS['debug_info']['database_connection'] = 'Attempting to connect to database';
    
    // Verify database connection
    if (!$conn) {
        throw new Exception('Database connection failed: ' . print_r(sqlsrv_errors(), true));
    }
    
    // First, let's get the list of all tables in the database
    $tablesQuery = "SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_TYPE = 'BASE TABLE'";
    $tablesStmt = sqlsrv_query($conn, $tablesQuery);
    if ($tablesStmt === false) {
        $errors = sqlsrv_errors();
        throw new Exception('Failed to get table list: ' . print_r($errors, true));
    }
    
    $allTables = [];
    while ($table = sqlsrv_fetch_array($tablesStmt, SQLSRV_FETCH_ASSOC)) {
        $allTables[] = $table['TABLE_NAME'];
    }
    
    $GLOBALS['debug_info']['all_tables'] = $allTables;
    
    // Get the structure of the appointments table
    $appointmentsColumns = [];
    if (in_array('appointments', $allTables)) {
        $columnsQuery = "SELECT COLUMN_NAME, DATA_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'appointments'";
        $columnsStmt = sqlsrv_query($conn, $columnsQuery);
        if ($columnsStmt !== false) {
            while ($col = sqlsrv_fetch_array($columnsStmt, SQLSRV_FETCH_ASSOC)) {
                $appointmentsColumns[] = $col;
            }
        }
    }
    
    $GLOBALS['debug_info']['appointments_columns'] = $appointmentsColumns;
    
    // Build the most basic query possible with only the columns we know exist
    $tsql = "
        SELECT TOP 10  -- Limit to 10 for testing
            a.*
        FROM 
            appointments a
        ORDER BY 
            a.appointment_date DESC
    ";
    
    $GLOBALS['debug_info']['final_query'] = $tsql;
    
    // Execute the query
    $stmt = sqlsrv_query($conn, $tsql);
    
    if ($stmt === false) {
        $errors = sqlsrv_errors();
        $GLOBALS['debug_info']['query_error'] = $errors;
        throw new Exception('Failed to execute query: ' . print_r($errors, true));
    }
    
    $appointments = [];
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        // Format the data to match frontend expectations
        $appointment = [
            'id' => $row['appointment_id'] ?? null,
            'customer_name' => 'Customer ' . ($row['customer_id'] ?? 'N/A'),
            'phone' => $row['phone'] ?? 'N/A',
            'service' => 'Service ' . ($row['service_id'] ?? 'N/A'),
            'appointment_date' => isset($row['appointment_date']) ? $row['appointment_date']->format('Y-m-d') : 'N/A',
            'appointment_time' => isset($row['appointment_time']) ? $row['appointment_time']->format('H:i:s') : '',
            'amount' => $row['amount'] ?? '0.00',
            'status' => $row['status'] ?? 'pending',
            'notes' => $row['notes'] ?? ''
        ];
        
        $appointments[] = $appointment;
    }
    
    // Return the appointments with debug info
    sendJsonResponse(true, 'Appointments retrieved successfully', $appointments);
    
} catch (Exception $e) {
    // Log the full error with stack trace
    error_log("Error in get_appointments.php: " . $e->getMessage() . "\n" . $e->getTraceAsString());
    
    // Prepare detailed error info
    $errorInfo = [
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
    ];
    
    // Add SQL Server errors if any
    if (function_exists('sqlsrv_errors')) {
        $sqlErrors = sqlsrv_errors();
        if ($sqlErrors) {
            $errorInfo['sql_errors'] = $sqlErrors;
        }
    }
    
    // Include debug info in the response
    $GLOBALS['debug_info']['error_details'] = $errorInfo;
    
    http_response_code(500);
    sendJsonResponse(false, 'An error occurred while fetching appointments. ' . $e->getMessage(), [
        'error' => $errorInfo
    ]);
} finally {
    // Clean up resources
    if (isset($stmt) && $stmt !== false) {
        sqlsrv_free_stmt($stmt);
    }
    if (isset($tablesStmt) && $tablesStmt !== false) {
        sqlsrv_free_stmt($tablesStmt);
    }
    if (isset($columnsStmt) && $columnsStmt !== false) {
        sqlsrv_free_stmt($columnsStmt);
    }
    if (isset($conn) && $conn) {
        // Don't close connection here as it might be used elsewhere
    }
}
?>
