<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - EventEase</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);
  color: #fff;
  margin: 0;
  padding: 0;
}

.container {
  width: 90%;
  margin: 30px auto;
}

.header-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

h1 {
  margin: 0;
}

/* ✅ Add New Event Button */
.add-event-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: linear-gradient(90deg, #667eea, #764ba2);
  color: #fff;
  border: none;
  padding: 10px 20px;
  border-radius: 30px;
  font-weight: 600;
  font-size: 14px;
  cursor: pointer;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  transition: all 0.3s ease;
}

.add-event-btn:hover {
  background: linear-gradient(90deg, #5b6ee1, #6e48a3);
  transform: scale(1.05);
}

/* Dashboard Stats */
.stats {
  display: flex;
  justify-content: space-around;
  flex-wrap: wrap;
  margin-bottom: 30px;
}

.stat {
  background: rgba(255,255,255,0.2);
  border-radius: 10px;
  padding: 20px;
  width: 250px;
  text-align: center;
  box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

/* Table */
table {
  width: 100%;
  border-collapse: collapse;
  background: rgba(255,255,255,0.1);
  border-radius: 10px;
}

th, td {
  padding: 12px;
  text-align: center;
  border-bottom: 1px solid rgba(255,255,255,0.2);
}

th {
  background-color: rgba(255,255,255,0.3);
}

/* Buttons inside table */
button {
  padding: 5px 10px;
  border: none;
  border-radius: 5px;
  background: #6c63ff;
  color: #fff;
  cursor: pointer;
}

button:hover {
  background: #5a54e3;
}
</style>
</head>
<body>

<div class="container">
  
  <!-- ✅ Header with Add Button -->
  <div class="header-bar">
    <h1>Admin Dashboard - EventEase</h1>
    <button class="add-event-btn" onclick="window.location.href='add_event.html'">
      ➕ ADD NEW EVENT
    </button>
  </div>

  <!-- Dashboard Stats -->
  <div class="stats">
    <div class="stat">
      <h3>Total Events</h3>
      <p id="adminTotalEvents">0</p>
    </div>
    <div class="stat">
      <h3>Total Users</h3>
      <p id="adminTotalUsers">0</p>
    </div>
    <div class="stat">
      <h3>Total Registrations</h3>
      <p id="adminTotalRegistrations">0</p>
    </div>
    <div class="stat">
      <h3>Pending Verifications</h3>
      <p id="adminPendingVerifications">0</p>
    </div>
  </div>

  <!-- Event List -->
  <h2 style="text-align:center;">Event List</h2>
  <table>
    <thead>
      <tr>
        <th>Title</th>
        <th>Date</th>
        <th>Price</th>
        <th>Capacity</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody id="adminEventsTable">
      <tr><td colspan="5">Loading events...</td></tr>
    </tbody>
  </table>
</div>

<script>
/* -------- Fetch and Update Dashboard Stats -------- */
async function updateAdminStats() {
  try {
    const res = await fetch('fetch_event.php');
    const data = await res.json();

    if (data.status === 'success') {
      document.getElementById('adminTotalEvents').textContent = data.data.events;
      document.getElementById('adminTotalUsers').textContent = data.data.users;
      document.getElementById('adminTotalRegistrations').textContent = data.data.registrations;
      document.getElementById('adminPendingVerifications').textContent = '0';
    } else {
      console.error('Failed to load stats:', data.message);
    }
  } catch (error) {
    console.error('Error fetching stats:', error);
  }
}

/* -------- Load All Events for Admin -------- */
async function loadAdminEvents() {
  try {
    const res = await fetch('fetch_events.php');
    const data = await res.json();
    const tbody = document.getElementById('adminEventsTable');
    tbody.innerHTML = '';

    if (data.status !== 'success' || data.data.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="5" style="text-align: center; padding: 40px; color: #7f8c8d;">
            <div style="font-size: 2rem; margin-bottom: 10px;">🎭</div>
            No events created yet
          </td>
        </tr>`;
      return;
    }

    data.data.forEach(event => {
      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${event.title}</td>
        <td>${event.event_date}</td>
        <td>₹${event.price}</td>
        <td>${event.capacity || 'N/A'}</td>
        <td>
          <button onclick="editEvent(${event.id})">✏️ Edit</button>
        </td>`;
      tbody.appendChild(row);
    });
  } catch (error) {
    console.error('Error loading events:', error);
  }
}

function editEvent(id) {
  alert('Edit feature coming soon! (Event ID: ' + id + ')');
}

/* -------- Initialize Dashboard -------- */
document.addEventListener('DOMContentLoaded', () => {
  updateAdminStats();
  loadAdminEvents();
});
</script>

</body>
</html>
