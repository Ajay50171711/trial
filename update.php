<?php
header('Content-Type: application/json');
require __DIR__ . '/config.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
http_response_code(405);
echo json_encode(['success' => false, 'error' => 'Method not allowed']);
exit;
}


$input = json_decode(file_get_contents('php://input'), true);
if (!$input) { $input = $_POST; }


$id = (int)($input['id'] ?? 0);
$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$phone = trim($input['phone'] ?? '');


if ($id <= 0) {
http_response_code(400);
echo json_encode(['success' => false, 'error' => 'Valid id is required']);
exit;
}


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
$stmt = $pdo->prepare('UPDATE contacts SET name = ?, email = ?, phone = ? WHERE id = ?');
$stmt->execute([$name, $email, $phone !== '' ? $phone : null, $id]);
echo json_encode(['success' => true]);
} catch (Throwable $e) {
http_response_code(500);
echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}