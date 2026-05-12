<?php
/**
 * Database connection file
 * Safe for production
 */

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=xtechcode_newxtech;charset=utf8mb4",
        "xtechcode_newxtech_user",
        "8Rsy-jivs&aPzv^",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    // Do NOT expose error details in production
    die("Database connection failed");
}
