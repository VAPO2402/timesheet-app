<?php
// api/time_entries.php
header('Content-Type: application/json');
include '../includes/db.php';
include '../includes/functions.php';
$pdo = getDbConnection();

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    try {
        validateHours($data['hours']);
        checkDailyTotal($pdo, $data['user_id'], $data['entry_date'], $data['hours']);
        
        $stmt = $pdo->prepare("INSERT INTO time_entries (user_id, project_id, activity_id, entry_date, hours, notes) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$data['user_id'], $data['project_id'], $data['activity_id'], $data['entry_date'], $data['hours'], $data['notes'] ?? null]);
        echo json_encode(['id' => $pdo->lastInsertId()]);
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['code' => 400, 'message' => $e->getMessage()]);
    }
} elseif ($method == 'GET') {
    $user_id = $_GET['user_id'];
    $week_start = getWeekStart($_GET['week_start'] ?? date('Y-m-d'));
    $week_end = date('Y-m-d', strtotime($week_start . ' +6 days'));
    
    $sql = "SELECT * FROM time_entries WHERE user_id = ? AND entry_date BETWEEN ? AND ?";
    if (isset($_GET['project_id'])) $sql .= " AND project_id = ?";
    
    $stmt = $pdo->prepare($sql);
    $params = [$user_id, $week_start, $week_end];
    if (isset($_GET['project_id'])) $params[] = $_GET['project_id'];
    $stmt->execute($params);
    
    $entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $grouped = [];
    foreach ($entries as $entry) {
        $grouped[$entry['entry_date']][] = $entry;
    }
    echo json_encode($grouped);
} elseif ($method == 'PATCH') {
    $id = $_GET['id'];
    $data = json_decode(file_get_contents('php://input'), true);
    
    $stmt = $pdo->prepare("SELECT status FROM time_entries WHERE id = ?");
    $stmt->execute([$id]);
    if ($stmt->fetchColumn() != 'draft') {
        http_response_code(403);
        echo json_encode(['code' => 403, 'message' => 'Can only edit drafts']);
        exit;
    }
    
    try {
        if (isset($data['hours'])) validateHours($data['hours']);
        checkDailyTotal($pdo, $data['user_id'] ?? null, $data['entry_date'] ?? null, $data['hours'] ?? 0, $id);
        
        $updates = [];
        $params = [];
        foreach (['project_id', 'activity_id', 'entry_date', 'hours', 'notes'] as $field) {
            if (isset($data[$field])) {
                $updates[] = "$field = ?";
                $params[] = $data[$field];
            }
        }
        if (!empty($updates)) {
            $sql = "UPDATE time_entries SET " . implode(', ', $updates) . " WHERE id = ?";
            $params[] = $id;
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['code' => 400, 'message' => $e->getMessage()]);
    }
} elseif ($method == 'DELETE') {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT status FROM time_entries WHERE id = ?");
    $stmt->execute([$id]);
    if ($stmt->fetchColumn() != 'draft') {
        http_response_code(403);
        echo json_encode(['code' => 403, 'message' => 'Can only delete drafts']);
        exit;
    }
    
    $stmt = $pdo->prepare("DELETE FROM time_entries WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['success' => true]);
}