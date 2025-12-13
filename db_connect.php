<?php

$serverName = "DALANDAN";
$database = "TRIOLOGICS";
$uid = ""; // If using Windows Authentication, leave empty
$pwd = ""; // If using Windows Authentication, leave empty

$connection = [
    "Database" => $database,
    "Uid" => $uid,
    "Pwd" => $pwd,
    "ConnectionPooling" => "1"
];

$conn = sqlsrv_connect($serverName, $connection);
if(!$conn) {
    die(print_r(sqlsrv_errors(), true));
}

$tsql = "SELECT * FROM Employee_table";
$stmt = sqlsrv_query($conn, $tsql);
if($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>

if($stmt == false){
    echo 'Error';
}

while($obj = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
    echo $obj['Employee_ID'].'<\br>';
}
sqlsrv_free_stmt($stmt);
sqlsrv_close($conn);
?>