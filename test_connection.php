<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$serverName = "DALANDAN";
$database = "TRIOLOGIC";
$uid = ""; // If using Windows Authentication, leave empty
$pwd = ""; // If using Windows Authentication, leave empty

$connection = [
    "Database" => $database,
    "Uid" => $uid,
    "Pwd" => $pwd,
    "ConnectionPooling" => "1"
];

try {
    $conn = sqlsrv_connect($serverName, $connection);
    if ($conn) {
        echo "Connection successful!";
        // Test query
        $tsql = "SELECT TOP 1 * FROM Employee_table";
        $stmt = sqlsrv_query($conn, $tsql);
        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            echo "<pre>" . print_r($row, true) . "</pre>";
        }
        sqlsrv_free_stmt($stmt);
    } else {
        die(print_r(sqlsrv_errors(), true));
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
