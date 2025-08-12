<?php
// views/time_entry.php
include '../includes/db.php';
include '../includes/functions.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$BASE = '..';
include 'header.php';
$user_id = $_SESSION['user_id'];
?>
<main>
    <h2>Enter Time</h2>
    <form id="time-entry-form">
        <label for="project_id">Project:</label>
        <select id="project_id" onchange="loadActivities(this.value, 'activity_id')"></select>
        <label for="activity_id">Activity:</label>
        <select id="activity_id"></select>
        <label for="entry_date">Date:</label>
        <input type="date" id="entry_date" required>
        <label for="hours">Hours:</label>
        <input type="number" id="hours" step="0.5" min="0.5" required>
        <label for="notes">Notes:</label>
        <textarea id="notes"></textarea>
        <button type="submit">Add</button>
        <div id="error" class="error"></div>
    </form>
    <h3>Current Entries (This Week)</h3>
    <div id="entries-list" class="grid"></div>
</main>
<?php include 'footer.php'; ?>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/app.js"></script>
<script>
loadProjects('project_id');

document.getElementById('time-entry-form').addEventListener('submit', async e => {
    e.preventDefault();
    const data = {
        user_id: <?php echo $user_id; ?>,
        project_id: document.getElementById('project_id').value,
        activity_id: document.getElementById('activity_id').value,
        entry_date: document.getElementById('entry_date').value,
        hours: parseFloat(document.getElementById('hours').value),
        notes: document.getElementById('notes').value
    };
    try {
        validateHours(data.hours);
        await apiFetch('../api/time_entries.php', 'POST', data);
        loadEntries();
    } catch (err) {
        showError(err.message);
    }
});

async function loadEntries(week_start = new Date().toISOString().slice(0,10)) {
    try {
        const entries = await apiFetch(`../api/time_entries.php?user_id=<?php echo $user_id; ?>&week_start=${week_start}`);
        const list = document.getElementById('entries-list');
        list.innerHTML = '';
        if (Object.keys(entries).length === 0) {
            list.innerHTML = '<p>No entries</p>';
        } else {
            for (const day in entries) {
                const dayDiv = document.createElement('div');
                dayDiv.innerHTML = `<h4>${day}</h4>`;
                entries[day].forEach(entry => {
                    dayDiv.innerHTML += `
                        <p>ID: ${entry.id} | Project: ${entry.project_id} | Activity: ${entry.activity_id} | Hours: ${entry.hours} | Notes: ${entry.notes}</p>
                        <button onclick="editEntry(${entry.id})">Edit</button>
                        <button onclick="deleteEntry(${entry.id})">Delete</button>
                    `;
                });
                list.appendChild(dayDiv);
            }
        }
    } catch (err) {
        showError(err.message);
    }
}

async function editEntry(id) {
    const hours = prompt('New hours:');
    if (hours) {
        try {
            await apiFetch(`../api/time_entries.php?id=${id}`, 'PATCH', {hours: parseFloat(hours)});
            loadEntries();
        } catch (err) {
            showError(err.message);
        }
    }
}

async function deleteEntry(id) {
    if (confirm('Delete?')) {
        try {
            await apiFetch(`../api/time_entries.php?id=${id}`, 'DELETE');
            loadEntries();
        } catch (err) {
            showError(err.message);
        }
    }
}

loadEntries();
</script>