<?php
$host = "localhost";
$user = "root";
$pass = "Chitti@123";   // nee MySQL password
$db   = "car_rental";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
