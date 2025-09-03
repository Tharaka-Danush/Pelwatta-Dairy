<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "pelwatta"; // Make sure you create this in phpMyAdmin

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
