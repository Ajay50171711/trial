<?php
header('Content-Type: application/json');
require __DIR__ . '/config.php';


try {
// Optional simple search via ?q=term
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
$like = '%' . $q . '%';
$stmt = $pdo->prepare('SELECT * FROM contacts WHERE name LIKE ? OR email LIKE ? OR phone LIKE ? ORDER BY id DESC');
$stmt->execute([$like, $like, $like]);
} else {
$stmt = $pdo->query('SELECT * FROM contacts ORDER BY id DESC');
}
echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
} catch (Throwable $e) {
http_response_code(500);
echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}