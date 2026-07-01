<?php
include 'db_connect.php';

$result = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Events - EventEase</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);
  margin: 0;
  padding: 20px;
}
.container {
  max-width: 900px;
  margin: auto;
  background: white;
  border-radius: 10px;
  padding: 20px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}
h2 {
  text-align: center;
  color: #4e54c8;
  margin-bottom: 20px;
}
.event {
  border-bottom: 1px solid #eee;
  padding: 15px 0;
}
.event:last-child { border-bottom: none; }
.event h3 { color: #333; margin: 0 0 5px; }
.event p { margin: 5px 0; color: #555; }
</style>
</head>
<body>
<div class="container">
  <h2>📅 Upcoming Events</h2>
  <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="event">
      <h3><?= htmlspecialchars($row['title']); ?></h3>
      <p><strong>Date:</strong> <?= htmlspecialchars($row['event_date']); ?></p>
      <p><strong>Location:</strong> <?= htmlspecialchars($row['location']); ?></p>
      <p><?= nl2br(htmlspecialchars($row['description'])); ?></p>
    </div>
  <?php } ?>
</div>
</body>
</html>
