<?php
header('Content-Type: application/json');
require __DIR__ . '/config.php';


// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
http_response_code(405);
echo json_encode(['success' => false, 'error' => 'Method not allowed']);
exit;
}


// Read JSON body or form-url-encoded fallback
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) { $input = $_POST; }


$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$phone = trim($input['phone'] ?? '');


if ($name === '' || $email === '') {
http_response_code(400);
echo json_encode(['success' => false, 'error' => 'Name and email are required']);
exit;
}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
http_response_code(400);
echo json_encode(['success' => false, 'error' => 'Invalid email address']);
exit;
}


try {
$stmt = $pdo->prepare('INSERT INTO contacts (name, email, phone) VALUES (?, ?, ?)');
$stmt->execute([$name, $email, $phone !== '' ? $phone : null]);
echo json_encode(['success' => true, 'id' => (int)$pdo->lastInsertId()]);
} catch (Throwable $e) {
http_response_code(500);
echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}