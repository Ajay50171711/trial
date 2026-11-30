<?php
// Show errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/config.php'; // DB connection

try {
    $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone) VALUES (?, ?, ?)");
    $stmt->execute(["Test User", "test@example.com", "123456789"]);
    echo "✅ Insert successful. New ID: " . $pdo->lastInsertId();
} catch (Throwable $e) {
    echo "❌ Error: " . $e->getMessage();
}
