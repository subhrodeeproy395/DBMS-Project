<?php
$host = "127.0.0.1"; // Local loopback binding for cloud systems
$username = "root";
$password = ""; 
$dbname = "rd_cell";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
