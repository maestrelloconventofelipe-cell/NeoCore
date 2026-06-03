<?php
require_once __DIR__ . '/includes/ml_client.php';
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: private, max-age=21000'); // ~6h (tempo de vida do token ML)

$token = mlGetToken();
echo json_encode(['token' => $token ?: null]);
