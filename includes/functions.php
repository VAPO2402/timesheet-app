<?php
// includes/functions.php
function getWeekStart($date) {
    $dt = new DateTime($date);
    $dt->modify('monday this week');
    return $dt->format('Y-m-d');
}

function validateHours($hours) {
    if ($hours <= 0 || fmod($hours, 0.5) != 0) {
        throw new Exception('Hours must be >0 in 0.5 increments');
    }
}

function checkDailyTotal($pdo, $user_id, $entry_date, $new_hours, $exclude_id = null) {
    $sql = "SELECT SUM(hours) as total FROM time_entries WHERE user_id = :user_id AND entry_date = :entry_date";
    if ($exclude_id) $sql .= " AND id != :exclude_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $user_id, 'entry_date' => $entry_date] + ($exclude_id ? ['exclude_id' => $exclude_id] : []));
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    if ($total + $new_hours > 24) {
        throw new Exception('Daily total exceeds 24 hours');
    }
}

function getWeeklyTotals($pdo, $user_id, $week_start) {
    $week_end = date('Y-m-d', strtotime($week_start . ' +6 days'));
    $sql = "SELECT entry_date, SUM(hours) as daily_total, 
            SUM(CASE WHEN a.is_billable THEN hours ELSE 0 END) as billable,
            SUM(CASE WHEN a.is_billable = 0 THEN hours ELSE 0 END) as non_billable
            FROM time_entries te
            JOIN activities a ON te.activity_id = a.id
            WHERE user_id = :user_id AND entry_date BETWEEN :week_start AND :week_end
            GROUP BY entry_date";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $user_id, 'week_start' => $week_start, 'week_end' => $week_end]);
    $days = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $weekly_total = array_sum(array_column($days, 'daily_total'));
    $weekly_billable = array_sum(array_column($days, 'billable'));
    $weekly_non_billable = array_sum(array_column($days, 'non_billable'));
    
    return ['days' => $days, 'weekly_total' => $weekly_total, 'billable' => $weekly_billable, 'non_billable' => $weekly_non_billable];
}