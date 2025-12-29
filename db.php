<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$dbname = "rescue_strays";
$port = 3307;   // 🔴 IMPORTANT

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
