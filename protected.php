<?php
include 'config.php';

$headers = getallheaders();

if (!isset($headers['Authorization'])) {
    echo json_encode(["message" => "No token provided"]);
    exit;
}

$token = str_replace("Bearer ", "", $headers['Authorization']);

try {
   $decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key($key, 'HS256'));
    echo json_encode([
        "message" => "Access granted",
        "user" => $decoded->data
    ]);
} catch (Exception $e) {
    echo json_encode(["message" => "Access denied"]);
}
?>