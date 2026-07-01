<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database connection
$conn = new mysqli("localhost", "root", "Roma2006#", "login_app");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if (isset($_POST['email'], $_POST['password'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Prepare SQL query to find user
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Redirect based on role
        if ($user['role'] === 'admin') {
            header("Location: admin_dashboard.html"); // admin redirect
            exit();
        } else if ($user['role'] === 'user') {
            header("Location: user_dashboard.html"); // user redirect
            exit();
        } else {
            echo "❌ Unknown role!";
        }
    } else {
        echo "❌ Invalid email or password!";
    }

    $stmt->close();
} else {
    echo "⚠️ Please enter both email and password!";
}

$conn->close();
?>
