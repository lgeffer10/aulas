<?php
// c:\wamp64\www\aulas\setup_db.php
require 'db.php';

try {
    // Create Classes Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS classes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        description TEXT,
        color TEXT DEFAULT 'blue',
        icon TEXT DEFAULT 'academic-cap',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Create Notes Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS notes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        class_id INTEGER NOT NULL,
        content TEXT,
        raw_content TEXT, /* In case we want to store original before AI processing or formatting */
        type TEXT DEFAULT 'note', /* 'note', 'summary', 'definition' */
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
    )");

    echo "Database initialized successfully with tables: classes, notes.<br>";
    echo "Database file located at: " . $dbPath;

} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage();
}
?>
