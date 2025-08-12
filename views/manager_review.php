<?php
// views/manager_review.php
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
$manager_id = $_SESSION['user_id'];
?>
<main>
    <h2>Manager Review</h2>
    <form id="filters">
        <label for="user_id">User:</label>
        <select id="user_id">
            <option value="1">Alice</option>
            <option value="2">Bob</option>
        </select>
        <label for="week_start">Week:</label>
        <input type="date" id="week_start">
        <label for="project_id">Project:</label>
        <select id="project_id"></select>
        <button type="button" onclick="loadReview()">Filter</button>
    </form>
    <div id="review-summary"></div>
    <form id="decision-form" style="display:none;">
        <input type="hidden" id="ts_id">
        <label for="decision">Decision:</label>
        <select id="decision">
            <option value="approved">Approve</option>
            <option value="rejected">Reject</option>
        </select>
        <label for="comment">Comment:</label>
        <textarea id="comment"></textarea>
        <button type="submit">Submit Decision</button>
    </form>
    <div id="error" class="error"></div>
</main>
<?php include 'footer.php'; ?>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/app.js"></script>
<script>
loadProjects('project_id');

async function loadReview() {
    const user_id = document.getElementById('user_id').value;
    const week_start = document.getElementById('week_start').value || new Date().toISOString().slice(0,10);
    const project_id = document.getElementById('project_id').value;
    
    try {
        const ts = await apiFetch(`../api/timesheets.php?user_id=${user_id}&week_start=${week_start}`);
        const entriesUrl = `../api/time_entries.php?user_id=${user_id}&week_start=${week_start}` + (project_id ? `&project_id=${project_id}` : '');
        const entries = await apiFetch(entriesUrl);
        
        const summary = document.getElementById('review-summary');
        summary.innerHTML = `<h3>Status: ${ts.status}</h3>
            <p>Weekly Total: ${ts.totals.weekly_total} hours | Billable: ${ts.totals.billable} | Non-Billable: ${ts.totals.non_billable}</p>
            <table><thead><tr><th>Day</th><th>Entries</th></tr></thead><tbody>`;
        for (const day in entries) {
            summary.innerHTML += `<tr><td>${day}</td><td>`;
            entries[day].forEach(e => {
                summary.innerHTML += `Project ${e.project_id}, Activity ${e.activity_id}, Hours ${e.hours}<br>`;
            });
            summary.innerHTML += '</td></tr>';
        }
        summary.innerHTML += '</tbody></table>';
        
        const form = document.getElementById('decision-form');
        if (ts.status === 'submitted') {
            document.getElementById('ts_id').value = ts.id;
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    } catch (err) {
        showError(err.message);
    }
}

document.getElementById('decision-form').addEventListener('submit', async e => {
    e.preventDefault();
    const data = {
        decision: document.getElementById('decision').value,
        comment: document.getElementById('comment').value,
        manager_id: <?php echo $manager_id; ?>
    };
    try {
        await apiFetch(`../api/timesheets.php?action=decision&id=${document.getElementById('ts_id').value}`, 'POST', data);
        loadReview();
    } catch (err) {
        showError(err.message);
    }
});

loadReview();
</script>