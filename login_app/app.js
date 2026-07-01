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

            data.data.forEach(event => {
                const card = document.createElement('div');
                card.className = 'event-card';
                card.style.border = "1px solid #ccc";
                card.style.padding = "15px";
                card.style.borderRadius = "10px";
                card.style.background = "#fff";
                card.style.boxShadow = "0 2px 6px rgba(0,0,0,0.1)";

                card.innerHTML = `
                    <h3 style="color:#4e54c8;">${event.title}</h3>
                    <p>${event.description}</p>
                    <p><strong>📅 Date:</strong> ${event.event_date}</p>
                    <p><strong>📍 Location:</strong> ${event.location || 'N/A'}</p>
                    ${event.latitude && event.longitude ? 
                        `<p><strong>🌐 Coordinates:</strong> ${event.latitude}, ${event.longitude}</p>` 
                        : ''}
                    <button class="register-btn" style="margin-top:10px;">Register Now</button>
                `;
                container.appendChild(card);
            });
        })
        .catch(error => {
            console.error("Error loading events:", error);
        });
}
</script>
