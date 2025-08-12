<?php
// views/projects.php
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
?>
<main>
    <h2>Projects</h2>
    <form id="create-project">
        <label for="name">Name:</label>
        <input type="text" id="name" required>
        <label for="client_name">Client:</label>
        <input type="text" id="client_name">
        <label for="start_date">Start Date:</label>
        <input type="date" id="start_date">
        <label for="end_date">End Date:</label>
        <input type="date" id="end_date">
        <button type="submit">Create</button>
        <div id="error" class="error"></div>
    </form>
    <h3>List</h3>
    <table id="projects-list">
        <thead><tr><th>ID</th><th>Name</th><th>Active</th></tr></thead>
        <tbody></tbody>
    </table>
</main>
<?php include 'footer.php'; ?>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/app.js"></script>
<script>
document.getElementById('create-project').addEventListener('submit', async e => {
    e.preventDefault();
    const data = {
        name: document.getElementById('name').value,
        client_name: document.getElementById('client_name').value,
        start_date: document.getElementById('start_date').value,
        end_date: document.getElementById('end_date').value
    };
    try {
        await apiFetch('../api/projects.php', 'POST', data);
        loadProjectsList();
    } catch (err) {
        showError(err.message);
    }
});

async function loadProjectsList() {
    try {
        const projects = await apiFetch('../api/projects.php');
        const tbody = document.querySelector('#projects-list tbody');
        tbody.innerHTML = '';
        if (projects.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3">No projects</td></tr>';
        } else {
            projects.forEach(p => {
                tbody.innerHTML += `<tr><td>${p.id}</td><td>${p.name}</td><td>${p.is_active ? 'Yes' : 'No'}</td></tr>`;
            });
        }
    } catch (err) {
        showError(err.message);
    }
}
loadProjectsList();
</script>