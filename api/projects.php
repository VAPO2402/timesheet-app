<?php
// api/projects.php
header('Content-Type: application/json');
include '../includes/db.php';
include '../includes/functions.php';
$pdo = getDbConnection();

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    try {
        $stmt = $pdo->prepare("INSERT INTO projects (name, client_name, start_date, end_date) VALUES (?, ?, ?, ?)");
        $stmt->execute([$data['name'], $data['client_name'] ?? null, $data['start_date'] ?? null, $data['end_date'] ?? null]);
        echo json_encode(['id' => $pdo->lastInsertId()]);
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['code' => 400, 'message' => $e->getMessage()]);
    }
} elseif ($method == 'GET') {
    $stmt = $pdo->query("SELECT * FROM projects");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}