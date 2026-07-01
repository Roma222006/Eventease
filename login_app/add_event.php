<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli("localhost", "root", "Oviya#", "login_app");
if ($conn->connect_error) {
    echo json_encode(["success" => false, "error" => "Database connection failed: " . $conn->connect_error]);
    exit;
}

// Read raw JSON
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode([
        "success" => false,
        "error" => "No data received or invalid JSON",
        "raw_input" => $raw // Debug
    ]);
    exit;
}

// Extract & sanitize
$title = $conn->real_escape_string($data['title'] ?? '');
$description = $conn->real_escape_string($data['description'] ?? '');
$event_date = $conn->real_escape_string($data['date'] ?? '');
$location = $conn->real_escape_string($data['venue'] ?? '');
$amount = $conn->real_escape_string($data['price'] ?? 0);

// ✅ Insert
$sql = "INSERT INTO events (title, description, event_date, location, amount)
        VALUES ('$title', '$description', '$event_date', '$location', '$amount')";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Event added successfully!"]);
} else {
    echo json_encode(["success" => false, "error" => $conn->error]);
}

$conn->close();
?>
