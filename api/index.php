<?php

// Ensure writable SQLite copy in /tmp on Vercel serverless runtime
$dbConnection = getenv('DB_CONNECTION') ?: 'sqlite';
$dbPath = getenv('DB_DATABASE') ?: '/tmp/database.sqlite';

if ($dbConnection === 'sqlite' && str_starts_with($dbPath, '/tmp/') && !file_exists($dbPath)) {
    $sourceDb = __DIR__ . '/../database/database.sqlite';
    if (file_exists($sourceDb)) {
        @copy($sourceDb, $dbPath);
    } else {
        @touch($dbPath);
    }
}

require __DIR__ . '/../public/index.php';
