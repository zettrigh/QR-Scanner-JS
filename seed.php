<?php
$config = require __DIR__ . '/config/database.php';

try {
    // Connect without DB first to create it if not exists
    $dsn = "mysql:host={$config['host']};charset={$config['charset']}";
    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$config['db']}`");
    $pdo->exec("USE `{$config['db']}`");

    // Create books table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS books (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            author VARCHAR(255) NOT NULL,
            qr_token VARCHAR(255) UNIQUE NOT NULL,
            status ENUM('available', 'loaned') DEFAULT 'available'
        )
    ");

    // Create loans table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS loans (
            id INT AUTO_INCREMENT PRIMARY KEY,
            book_id INT NOT NULL,
            user_id INT NOT NULL,
            loan_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (book_id) REFERENCES books(id)
        )
    ");

    // Clear existing data to avoid duplicates during test seeding
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    $pdo->exec("TRUNCATE TABLE loans");
    $pdo->exec("TRUNCATE TABLE books");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    // Insert dummy books
    $stmt = $pdo->prepare("INSERT INTO books (title, author, qr_token, status) VALUES (?, ?, ?, ?)");
    
    $books = [
        ['Clean Code', 'Robert C. Martin', 'QR_CLEAN_CODE_001', 'available'],
        ['The Pragmatic Programmer', 'Andrew Hunt', 'QR_PRAGMATIC_002', 'available'],
        ['Design Patterns', 'Erich Gamma', 'QR_PATTERNS_003', 'available'],
        ['Refactoring', 'Martin Fowler', 'QR_REFACTORING_004', 'available'],
        ['Domain-Driven Design', 'Eric Evans', 'QR_DDD_005', 'available']
    ];

    foreach ($books as $book) {
        $stmt->execute($book);
    }

    echo "Base de datos inicializada y libros insertados exitosamente.\n";

} catch (PDOException $e) {
    echo "Error de base de datos: " . $e->getMessage() . "\n";
}
