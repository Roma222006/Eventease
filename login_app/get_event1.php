<?php
header("Content-Type: application/json");

// Database connection
$conn = new mysqli("localhost", "root", "Roma2006#", "login_app");

// Check connection
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit();
}

// Fetch events
$sql = "SELECT id, title, description, event_date, location FROM events ORDER BY event_date ASC";
$result = $conn->query($sql);

$events = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
}

echo json_encode(["status" => "success", "data" => $events]);
$conn->close();
?>
