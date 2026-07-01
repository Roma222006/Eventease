<?php
header('Content-Type: application/json');

// Database connection
$conn = new mysqli("localhost", "root", "Roma2006#", "login_app");

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed"]));
}

// ✅ Read POST data (from FormData)
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$age = $_POST['age'] ?? '';
$organization = $_POST['organization'] ?? '';
$requirements = $_POST['requirements'] ?? '';
$event_id = $_POST['event_id'] ?? '';  // 👈 IMPORTANT: event_id added

// ✅ Check required fields
if (empty($name) || empty($email) || empty($event_id)) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// ✅ Insert data into table
$stmt = $conn->prepare("INSERT INTO registrations (name, email, phone, age, organization, requirements, event_id)
                        VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssissi", $name, $email, $phone, $age, $organization, $requirements, $event_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Registration successful"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to register"]);
}

$stmt->close();
$conn->close();
?>
