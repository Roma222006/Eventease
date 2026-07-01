<?php
header('Content-Type: application/json');

// include the database connection
include 'db.php';

// fetch all events
$query = "SELECT id, title, event_date, price, capacity FROM events ORDER BY event_date DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    exit;
}

$events = [];
while ($row = mysqli_fetch_assoc($result)) {
    $events[] = $row;
}

echo json_encode(["status" => "success", "data" => $events]);
?>
