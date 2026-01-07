<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "event_management_system_075";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
