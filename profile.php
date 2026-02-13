<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

header('Content-Type: application/json');
require 'db.php';

// Check session
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$userId = $_SESSION['user_id'];

try {
    $sql = "SELECT Fname, Mname, Lname, email, username, gender, phone, altPhone
            FROM users
            WHERE id = $1";
    $params = [$userId];
    $result = pg_query_params($conn, $sql, $params);

    if ($result === false) {
        throw new Exception(pg_last_error($conn));
    }

    $user = pg_fetch_assoc($result);

    if ($user) {
        echo json_encode($user);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'User not found']);
    }
} catch (Exception $ex) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error', 'details' => $ex->getMessage()]);
}
