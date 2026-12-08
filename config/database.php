
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "thrift6109";
$port = 3306;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    $conn = new mysqli(
        $host,
        $username,
        $password,
        $database,
        $port
    );

    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {

    error_log("Database Connection Error: " . $e->getMessage());

    die("Unable to connect to the database.");

}
