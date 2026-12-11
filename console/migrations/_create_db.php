<?php
try {
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    $pdo->exec('CREATE DATABASE IF NOT EXISTS ad_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    echo "Database 'ad_management' created/verified successfully.\n";
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
