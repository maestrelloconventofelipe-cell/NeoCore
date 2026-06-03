<?php
/**
 * NeoCore — debug_ml.php
 * APAGAR DEPOIS DO TESTE
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/ml_token.php';

$token = getMLToken();
$url   = 'https://api.mercadolibre.com/sites/MLB/search?q=notebook&limit=3';

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 10,
    CURLOPT_USERAGENT      => 'NeoCore/1.0',
    CURLOPT_HTTPHEADER     => ["Authorization: Bearer {$token}"],
    CURLOPT_SSL_VERIFYPEER => true,
]);
$body = curl_exec($ch);
$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo json_encode([
    'http_code'    => $http,
    'token_inicio' => substr($token, 0, 25) . '...',
    'resposta'     => json_decode($body, true) ?? $body,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);