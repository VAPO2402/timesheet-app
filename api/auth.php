<?php
// api/auth.php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json');

try {
    include '../includes/db.php';
    $pdo = getDbConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['code' => 500, 'message' => 'Database connection failed']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents('php://input'), true);

if ($method == 'POST' && isset($_GET['action']) && $_GET['action'] == 'signup') {
    $name = $data['name'];
    $email = $data['email'];
    $password = password_hash($data['password'], PASSWORD_BCRYPT);
    $role = $data['role'] ?? 'employee';

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $password, $role]);
        echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['code' => 400, 'message' => 'Signup failed: ' . $e->getMessage()]);
    }
} elseif ($method == 'POST' && isset($_GET['action']) && $_GET['action'] == 'login') {
    $email = $data['email'];
    $password = $data['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        echo json_encode(['success' => true]);
    } else {
        http_response_code(401);
        echo json_encode(['code' => 401, 'message' => 'Invalid credentials']);
    }
} elseif ($method == 'GET' && isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_start();
    session_destroy();
    echo json_encode(['success' => true]);
}