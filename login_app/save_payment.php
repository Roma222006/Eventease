<?php
$servername = "localhost";
$username = "root";
$password = "Roma2006#";
$dbname = "login_app";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'] ?? 'Guest';
$upi_id = $_POST['upi_id'] ?? '';
$event_id = $_POST['event_id'] ?? 0;
$amount = $_POST['amount'] ?? 0;

$sql = "INSERT INTO paymentsss (name, method, upi_id, amount) VALUES (?, 'UPI', ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssd", $name, $upi_id, $amount);

if ($stmt->execute()) {
  echo "<h2 style='text-align:center;color:green;'>✅ Payment Successful!</h2>";
  echo "<p style='text-align:center;'>Thank you, $name. Your payment of ₹$amount has been recorded.</p>";
  echo "<p style='text-align:center;'><a href='events.php'>Back to Events</a></p>";
} else {
  echo "<h2 style='text-align:center;color:red;'>❌ Payment Failed!</h2>";
}

$stmt->close();
$conn->close();
?>
