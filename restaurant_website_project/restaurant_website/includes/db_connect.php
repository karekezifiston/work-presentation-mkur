<?php
// Database connection (PDO)
$host = 'localhost';
$dbname = 'restaurant_db';
$username = 'root';
$password = ''; // Default XAMPP MySQL password is usually empty.

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        $options
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check includes/db_connect.php and import database/restaurant_db.sql.');
}
