<?php
$host = "localhost";
$user = "root";
$pass = ""; // XAMPP walo ke liye blank
$db   = "eventease";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
