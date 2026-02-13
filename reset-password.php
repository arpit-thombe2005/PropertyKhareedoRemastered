<?php
session_start();
header('Content-Type: application/json');
require 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
$token = trim($data['token'] ?? '');
$password = $data['password'] ?? '';

if (!$token || !$password) {
    http_response_code(400);
    echo json_encode(['error'=>'Missing token or password.']);
    exit;
}

// Find user by token and check expiry
$sql = "SELECT id, reset_expiry FROM users WHERE reset_token = $1";
$params = [$token];
$result = pg_query_params($conn, $sql, $params);
$user = pg_fetch_assoc($result);

if (!$user) {
    http_response_code(400);
    echo json_encode(['error'=>'Invalid or expired token.']);
    exit;
}
// PostgreSQL returns timestamp as string, convert to timestamp
$expiryTimestamp = strtotime($user['reset_expiry']);

if ($expiryTimestamp < time()) {
    http_response_code(400);
    echo json_encode(['error'=>'Reset link has expired. Please request again.']);
    exit;
}


// Hash new password and update user
$password_hash = password_hash($password, PASSWORD_DEFAULT);
$sql = "UPDATE users SET password_hash = $1, reset_token = NULL, reset_expiry = NULL WHERE id = $2";
$params = [$password_hash, $user['id']];
$res = pg_query_params($conn, $sql, $params);

if ($res === false) {
    http_response_code(500);
    echo json_encode(['error'=>'Database error.']);
    exit;
}

echo json_encode(['message' => 'Password has been reset successfully.']);
?>
