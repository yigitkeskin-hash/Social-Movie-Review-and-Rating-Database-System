<?php
// db_connect.php - MySQL connection helper
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "group56_phase4";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
