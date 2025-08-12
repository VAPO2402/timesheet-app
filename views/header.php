<?php
// views/header.php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$BASE = isset($BASE) ? $BASE : '.';
$user_id = $_SESSION['user_id'] ?? null;
$role = $_SESSION['role'] ?? 'employee';
?>
<header>
    <nav>
        <a href="<?php echo $BASE; ?>/index.php">Home</a>
        <a href="<?php echo $BASE; ?>/views/projects.php">Projects</a>
        <a href="<?php echo $BASE; ?>/views/activities.php">Activities</a>
        <?php if ($role === 'employee'): ?>
            <a href="<?php echo $BASE; ?>/views/time_entry.php">Enter Time</a>
            <a href="<?php echo $BASE; ?>/views/weekly_timesheet.php">My Timesheet</a>
        <?php elseif ($role === 'manager'): ?>
            <a href="<?php echo $BASE; ?>/views/manager_review.php">Review Timesheets</a>
        <?php endif; ?>
        <a href="<?php echo $BASE; ?>/views/logout.php">Logout</a>
    </nav>
    <div>Current Role: <?php echo htmlspecialchars($role); ?><?php if ($user_id) { echo ' (User ID: '.(int)$user_id.')'; } ?></div>
</header>