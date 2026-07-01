<?php
// ✅ Display errors (for debugging)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ✅ Database connection
$servername = "localhost";
$username = "root";
$password = "Roma2006#"; // your MySQL password
$dbname = "login_app";

$conn = new mysqli($servername, $username, $password, $dbname);

// ✅ Check connection
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed."]));
}

// ✅ Get POST data
$name = $_POST['name'] ?? 'Guest';
$method = $_POST['method'] ?? 'UPI';
$upi_id = $_POST['upi_id'] ?? '';
$amount = $_POST['amount'] ?? 0;

// ✅ Validate input
if (empty($upi_id) || empty($amount)) {
    echo json_encode(["status" => "error", "message" => "Missing UPI ID or amount."]);
    exit;
}

// ✅ Store in database
$sql = "INSERT INTO paymentsss (name, method, upi_id, amount) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssd", $name, $method, $upi_id, $amount);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "✅ Payment Successful! ₹$amount recorded under $upi_id.",
        "redirect" => "payment_success.html"
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "❌ Payment failed. Try again."]);
}

$stmt->close();
$conn->close();
?>
