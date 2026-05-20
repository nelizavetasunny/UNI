<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'auth.php';

$jsonInput = file_get_contents('php://input');
$data = json_decode($jsonInput, true);

$user = isset($data['user']) ? trim($data['user']) : '';
$pass = isset($data['pass']) ? trim($data['pass']) : '';

if (login($user, $pass)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Невірний логін або пароль.']);
}
exit;
?>