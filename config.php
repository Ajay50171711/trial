<?php
// Update these values to match your MySQL credentials
$DB_HOST = 'localhost'; // or 'localhost'
$DB_NAME = 'contacts_app'; // database created in db.sql
$DB_USER = 'root'; // your MySQL username
$DB_PASS = 'Ajay@123'; // your MySQL password
$DB_CHARSET = 'utf8mb4';


$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=$DB_CHARSET";
$options = [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
PDO::ATTR_EMULATE_PREPARES => false,
];


try {
$pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
http_response_code(500);
header('Content-Type: application/json');
echo json_encode(['success' => false, 'error' => 'DB connection failed: ' . $e->getMessage()]);
exit;
}