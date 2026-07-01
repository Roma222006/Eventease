<?php
header("Content-Type: application/json");

// Database connection
$conn = new mysqli("localhost", "root", "Roma2006#", "login_app");

// Check connection
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

// Fetch all events ordered by date
$sql = "SELECT id, title, description, event_date, location  
        FROM events
        ORDER BY event_date ASC";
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventEase - User Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js"></script>
</head>
<body class="page-fade-in">
    <div class="header">
        <div class="logo">✨ EventEase</div>
        <div>
            <span id="userWelcome" style="margin-right: 15px; font-weight: 600;"></span>
            <button class="nav-btn" onclick="window.location.href='index.html'">Logout</button>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2 style="margin-bottom: 25px; color: #2c3e50;">🎪 Available Events</h2>
            <div class="events-grid" id="userEventsContainer">
                <!-- Events loaded from PHP will appear here -->
            </div>
        </div>

        <div class="card">
            <h2 style="margin-bottom: 25px; color: #2c3e50;">📋 My Registrations</h2>
            <div id="myRegistrations">
                <!-- Future feature: registrations will appear here -->
            </div>
        </div>
    </div>

    <script src="app.js"></script>

    <!-- ✅ Fetch Events from PHP and Show Dynamically -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const user = checkAuth ? checkAuth() : null;
        if (!user || user.role === 'admin') {
            window.location.href = 'index.html';
            return;
        }

        document.getElementById('userWelcome').textContent = `Welcome, ${user.name}!`;
        loadAvailableEvents();
    });

    function loadAvailableEvents() {
        fetch('user_dashboard.php')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('userEventsContainer');
                container.innerHTML = '';

                if (data.status !== "success" || data.data.length === 0) {
                    container.innerHTML = `
                        <div style="text-align:center; padding:40px; color:#7f8c8d;">
                            <div style="font-size:3rem;">🎭</div>
                            <h3>No events available</h3>
                            <p>New events will appear here soon!</p>
                        </div>
                    `;
                    return;
                }

                data.data.forEach(event => {
                    const eventCard = document.createElement('div');
                    eventCard.className = 'event-card';
                    eventCard.style.border = "1px solid #ccc";
                    eventCard.style.padding = "15px";
                    eventCard.style.borderRadius = "10px";
                    eventCard.style.background = "#fff";
                    eventCard.style.boxShadow = "0 2px 6px rgba(0,0,0,0.1)";

                    eventCard.innerHTML = `
                        <h3 style="color:#4e54c8;">${event.title}</h3>
                        <p>${event.description}</p>
                        <p><strong>📅 Date:</strong> ${event.event_date}</p>
                        <p><strong>📍 Location:</strong> ${event.location}</p>
                        <button class="register-btn" style="margin-top:10px;" onclick="openRegisterForm(${event.id}, '${event.title}')">
    Register Now
</button>

                    `;
                    container.appendChild(eventCard);
                });
            })
            .catch(error => {
                console.error("Error loading events:", error);
            });
    }
document.addEventListener('DOMContentLoaded', () => {
    // 🧩 Check if user is logged in
    const user = checkAuth ? checkAuth() : { name: 'User', role: 'user' };

    if (!user || user.role === 'admin') {
        window.location.href = 'index.html';
        return;
    }

    document.getElementById('userWelcome').textContent = `Welcome, ${user.name}!`;

    // Load available events from database
    loadAvailableEvents();
});

function loadAvailableEvents() {
    fetch('get_event1.php')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('userEventsContainer');
            container.innerHTML = '';

            if (!data || data.status !== "success" || data.data.length === 0) {
                container.innerHTML = `
                    <div style="text-align:center; padding:40px; color:#7f8c8d;">
                        <div style="font-size:3rem;">🎭</div>
                        <h3>No events available</h3>
                        <p>New events will appear here soon!</p>
                    </div>
                `;
                return;
            }

            // 🪄 Loop through each event and create cards dynamically
            data.data.forEach(event => {
                const card = document.createElement('div');
                card.className = 'event-card';
                card.style.border = "1px solid #ccc";
                card.style.padding = "15px";
                card.style.borderRadius = "10px";
                card.style.background = "#fff";
                card.style.boxShadow = "0 2px 6px rgba(0,0,0,0.1)";
                card.style.transition = "0.3s";

                card.innerHTML = `
                    <div style="font-size:1.3rem; font-weight:600; color:#2c3e50;">${event.title}</div>
                    <div style="color:#7f8c8d; margin:5px 0;">${event.description}</div>
                    <div><strong>📅 Date:</strong> ${event.event_date}</div>
                    <div><strong>📍 Location:</strong> ${event.location || 'Not specified'}</div>
                    <button class="register-btn" 
                            style="margin-top:12px; background:#4e54c8; color:#fff; border:none; 
                                   padding:8px 12px; border-radius:8px; cursor:pointer;">
                        Register Now
                    </button>
                `;

                card.addEventListener('mouseover', () => {
                    card.style.transform = "scale(1.02)";
                });
                card.addEventListener('mouseout', () => {
                    card.style.transform = "scale(1)";
                });

                container.appendChild(card);
            });
        })
        .catch(error => {
            console.error("Error loading events:", error);
            const container = document.getElementById('userEventsContainer');
            container.innerHTML = `
                <p style="color:red;">⚠️ Unable to load events. Check console for details.</p>
            `;
        });
}
    </script>
</body>
</html>

