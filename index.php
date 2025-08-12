<?php
// index.php
include 'includes/db.php';
include 'includes/functions.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: views/login.php');
    exit();
}
$BASE = '.';
include 'views/header.php';
$role = $_SESSION['role'] ?? 'employee';
?>
<main>
    <h1>Welcome to Timesheet App</h1>
    <p>Role: <?php echo $role; ?></p>
    <?php if ($role == 'employee'): ?>
        <p>Go to <a href="views/time_entry.php">Enter Time</a> or <a href="views/weekly_timesheet.php">My Timesheet</a>.</p>
    <?php else: ?>
        <p>Go to <a href="views/manager_review.php">Review</a>.</p>
    <?php endif; ?>
</main>
<?php include 'views/footer.php'; ?>
<link rel="stylesheet" href="css/styles.css">
<script src="js/app.js"></script>