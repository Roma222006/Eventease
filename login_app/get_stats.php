<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "Roma2006#", "login_app");

if ($conn->connect_error) {
  echo json_encode(["status" => "error", "message" => "DB connection failed"]);
  exit;
}

$eventCount = $conn->query("SELECT COUNT(*) AS total FROM events")->fetch_assoc()['total'];
$userCount = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='user'")->fetch_assoc()['total'];
$registrationCount = $conn->query("SELECT COUNT(*) AS total FROM registrations")->fetch_assoc()['total'];

echo json_encode([
  "status" => "success",
  "data" => [
    "events" => $eventCount,
    "users" => $userCount,
    "registrations" => $registrationCount
  ]
]);

$conn->close();
?>
