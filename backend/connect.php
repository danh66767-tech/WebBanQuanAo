<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "a1";
$port = 3307; // hoặc 3307 tùy theo Laragon của bạn

$conn = new mysqli($servername, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>
