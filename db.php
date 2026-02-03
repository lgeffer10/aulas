<?php
// c:\wamp64\www\aulas\db.php

$dbPath = __DIR__ . '/database/database.sqlite';
$dbDir = dirname($dbPath);

// Ensure database directory exists
if (!is_dir($dbDir)) {
    mkdir($dbDir, 0777, true);
}

try {
    // Create (connect to) SQLite database in file
    $pdo = new PDO("sqlite:$dbPath");
    // Set errormode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Enable foreign keys constraints
    $pdo->exec("PRAGMA foreign_keys = ON;");
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
