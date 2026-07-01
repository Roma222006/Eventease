<?php
$servername = "localhost";
$username = "root";
$password = "Roma2006#";
$dbname = "login_app"; // change if your DB name differs

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die(json_encode(["status" => "error", "message" => "Database connection failed: " . $conn->connect_error]));
}
?>
