<?php
// views/activities.php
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
    <h2>Activities</h2>
    <form id="select-project">
        <label for="project_id">Select Project:</label>
        <select id="project_id" onchange="loadActivities(this.value, 'activities-list')"></select>
    </form>
    <form id="create-activity">
        <input type="hidden" id="create_project_id">
        <label for="name">Name:</label>
        <input type="text" id="name" required>
        <label for="is_billable">Billable:</label>
        <input type="checkbox" id="is_billable" checked>
        <button type="submit">Create</button>
        <div id="error" class="error"></div>
    </form>
    <h3>List</h3>
    <table id="activities-list">
        <thead><tr><th>ID</th><th>Name</th><th>Billable</th></tr></thead>
        <tbody></tbody>
    </table>
</main>
<?php include 'footer.php'; ?>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/app.js"></script>
<script>
loadProjects('project_id');

document.getElementById('select-project').addEventListener('change', e => {
    document.getElementById('create_project_id').value = e.target.value;
});

document.getElementById('create-activity').addEventListener('submit', async e => {
    e.preventDefault();
    const project_id = document.getElementById('create_project_id').value;
    if (!project_id) return showError('Select project first');
    const data = {
        name: document.getElementById('name').value,
        is_billable: document.getElementById('is_billable').checked
    };
    try {
        await apiFetch(`../api/activities.php?project_id=${project_id}`, 'POST', data);
        loadActivities(project_id, 'activities-list');
    } catch (err) {
        showError(err.message);
    }
});
</script>