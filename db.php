<?php
$conn = new mysqli("localhost", "phpuser", "Password@123", "studentdb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>