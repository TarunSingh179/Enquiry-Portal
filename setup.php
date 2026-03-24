<?php
// setup.php

$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Connect to MySQL server
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS admission_portal";
    $pdo->exec($sql);
    echo "Database created successfully<br>";

    // Connect to the specific database
    $pdo->exec("USE admission_portal");

    // Create enquiries table
    $sql = "CREATE TABLE IF NOT EXISTS enquiries (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        course VARCHAR(50) NOT NULL,
        message TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "Table enquiries created successfully<br>";

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
