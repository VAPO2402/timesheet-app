<?php
// api/timesheets.php
header('Content-Type: application/json');
include '../includes/db.php';
include '../includes/functions.php';
$pdo = getDbConnection();

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'POST' && isset($_GET['action']) && $_GET['action'] == 'submit') {
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = $data['user_id'];
    $week_start = getWeekStart($data['week_start_date']);
    
    try {
        $stmt = $pdo->prepare("SELECT id FROM timesheets WHERE user_id = ? AND week_start_date = ?");
        $stmt->execute([$user_id, $week_start]);
        $ts_id = $stmt->fetchColumn();
        if (!$ts_id) {
            $stmt = $pdo->prepare("INSERT INTO timesheets (user_id, week_start_date) VALUES (?, ?)");
            $stmt->execute([$user_id, $week_start]);
            $ts_id = $pdo->lastInsertId();
        }
        
        $stmt = $pdo->prepare("UPDATE timesheets SET status = 'submitted' WHERE id = ?");
        $stmt->execute([$ts_id]);
        
        $week_end = date('Y-m-d', strtotime($week_start . ' +6 days'));
        $stmt = $pdo->prepare("UPDATE time_entries SET status = 'submitted' WHERE user_id = ? AND entry_date BETWEEN ? AND ?");
        $stmt->execute([$user_id, $week_start, $week_end]);
        
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['code' => 400, 'message' => $e->getMessage()]);
    }
} elseif ($method == 'POST' && isset($_GET['action']) && $_GET['action'] == 'decision') {
    $data = json_decode(file_get_contents('php://input'), true);
    $ts_id = $_GET['id'];
    $decision = $data['decision'];
    $comment = $data['comment'];
    $manager_id = $data['manager_id'];
    
    if (!in_array($decision, ['approved', 'rejected'])) {
        http_response_code(400);
        echo json_encode(['code' => 400, 'message' => 'Invalid decision']);
        exit;
    }
    
    $stmt = $pdo->prepare("SELECT status, user_id, week_start_date FROM timesheets WHERE id = ?");
    $stmt->execute([$ts_id]);
    $ts = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($ts['status'] != 'submitted') {
        http_response_code(403);
        echo json_encode(['code' => 403, 'message' => 'Can only decide on submitted timesheets']);
        exit;
    }
    
    $stmt = $pdo->prepare("UPDATE timesheets SET status = ?, manager_id = ?, manager_comment = ?, decided_at = NOW() WHERE id = ?");
    $stmt->execute([$decision, $manager_id, $comment, $ts_id]);
    
    if ($decision == 'rejected') {
        $week_end = date('Y-m-d', strtotime($ts['week_start_date'] . ' +6 days'));
        $stmt = $pdo->prepare("UPDATE time_entries SET status = 'draft' WHERE user_id = ? AND entry_date BETWEEN ? AND ?");
        $stmt->execute([$ts['user_id'], $ts['week_start_date'], $week_end]);
    }
    
    echo json_encode(['success' => true]);
} elseif ($method == 'GET') {
    $user_id = $_GET['user_id'];
    $week_start = getWeekStart($_GET['week_start'] ?? date('Y-m-d'));
    
    $stmt = $pdo->prepare("SELECT * FROM timesheets WHERE user_id = ? AND week_start_date = ?");
    $stmt->execute([$user_id, $week_start]);
    $ts = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$ts) {
        $stmt = $pdo->prepare("INSERT INTO timesheets (user_id, week_start_date) VALUES (?, ?)");
        $stmt->execute([$user_id, $week_start]);
        $ts = ['id' => $pdo->lastInsertId(), 'status' => 'open', 'manager_comment' => null];
    }
    
    $totals = getWeeklyTotals($pdo, $user_id, $week_start);
    $ts['totals'] = $totals;
    
    echo json_encode($ts);
}