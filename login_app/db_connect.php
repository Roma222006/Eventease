
<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "eventease_db"; // change if your DB name is different

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
