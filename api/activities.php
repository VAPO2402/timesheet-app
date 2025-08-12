<?php
// api/activities.php
header('Content-Type: application/json');
include '../includes/db.php';
include '../includes/functions.php';
$pdo = getDbConnection();

$method = $_SERVER['REQUEST_METHOD'];
$project_id = $_GET['project_id'] ?? null;

if ($method == 'POST' && $project_id) {
    $data = json_decode(file_get_contents('php://input'), true);
    try {
        $stmt = $pdo->prepare("INSERT INTO activities (project_id, name, is_billable) VALUES (?, ?, ?)");
        $stmt->execute([$project_id, $data['name'], $data['is_billable'] ?? true]);
        echo json_encode(['id' => $pdo->lastInsertId()]);
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['code' => 400, 'message' => $e->getMessage()]);
    }
} elseif ($method == 'GET' && $project_id) {
    $stmt = $pdo->prepare("SELECT * FROM activities WHERE project_id = ?");
    $stmt->execute([$project_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}