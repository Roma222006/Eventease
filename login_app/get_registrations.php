<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "Roma2006#", "login_app");

if ($conn->connect_error) {
  echo json_encode(["status" => "error", "message" => "DB connection failed"]);
  exit;
}

$user_id = $_GET['user_id'];
$query = "
  SELECT e.id, e.title, e.description, e.event_date, e.price
  FROM registrations r
  JOIN events e ON r.event_id = e.id
  WHERE r.user_id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

$events = [];
while ($row = $res->fetch_assoc()) {
  $events[] = $row;
}

echo json_encode(["status" => "success", "data" => $events]);
$stmt->close();
$conn->close();
?>
