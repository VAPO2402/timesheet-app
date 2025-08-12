<?php
// views/weekly_timesheet.php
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
    <h2>My Weekly Timesheet</h2>
    <form id="select-week">
        <label for="week_start">Week Starting:</label>
        <input type="date" id="week_start" onchange="loadTimesheet(this.value)">
    </form>
    <div id="timesheet-summary"></div>
    <button id="submit-btn" style="display:none;" onclick="submitTimesheet()">Submit for Approval</button>
    <div id="error" class="error"></div>
</main>
<?php include 'footer.php'; ?>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/app.js"></script>
<script>
async function loadTimesheet(week_start = new Date().toISOString().slice(0,10)) {
    try {
        const ts = await apiFetch(`../api/timesheets.php?user_id=<?php echo $user_id; ?>&week_start=${week_start}`);
        const summary = document.getElementById('timesheet-summary');
        summary.innerHTML = `<h3>Status: ${ts.status}</h3>
            <p>Weekly Total: ${ts.totals.weekly_total} hours</p>
            <p>Billable: ${ts.totals.billable} | Non-Billable: ${ts.totals.non_billable}</p>
            <table><thead><tr><th>Day</th><th>Total</th><th>Billable</th><th>Non-Billable</th></tr></thead><tbody>`;
        ts.totals.days.forEach(day => {
            summary.innerHTML += `<tr><td>${day.entry_date}</td><td>${day.daily_total}</td><td>${day.billable}</td><td>${day.non_billable}</td></tr>`;
        });
        summary.innerHTML += '</tbody></table>';
        if (ts.manager_comment) summary.innerHTML += `<p>Comment: ${ts.manager_comment}</p>`;
        
        document.getElementById('submit-btn').style.display = ts.status === 'open' ? 'block' : 'none';
    } catch (err) {
        showError(err.message);
    }
}

async function submitTimesheet() {
    const week_start = document.getElementById('week_start').value;
    try {
        await apiFetch('../api/timesheets.php?action=submit', 'POST', {user_id: <?php echo $user_id; ?>, week_start_date: week_start});
        loadTimesheet(week_start);
    } catch (err) {
        showError(err.message);
    }
}

loadTimesheet();
</script>