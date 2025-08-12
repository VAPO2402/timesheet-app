<?php
// includes/db.php
function getDbConnection() {
    $env_file = __DIR__ . '/../.env';
    $dotenv = [];
    
    if (file_exists($env_file)) {
        $dotenv = parse_ini_file($env_file);
    }
    
    $host = $dotenv['DB_HOST'] ?? 'localhost';
    $dbname = $dotenv['DB_NAME'] ?? 'timesheet_db';
    $user = $dotenv['DB_USER'] ?? 'root';
    $pass = $dotenv['DB_PASS'] ?? '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        error_log("DB Connection failed: " . $e->getMessage());
        throw new Exception('Database connection failed');
    }
}
