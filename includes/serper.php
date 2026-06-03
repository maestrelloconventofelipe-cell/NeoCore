<?php
/**
 * NeoCore — includes/serper.php
 * Cliente para a API Serper.dev (Google Search/Shopping/Images)
 */
define('SERPER_KEY',  '78ba0f3b40266a9dc254a91bb4fd84f00f71894d');
define('SERPER_BASE', 'https://google.serper.dev');

function serperPost(string $endpoint, array $body): ?array {
    $ch = curl_init(SERPER_BASE . $endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($body),
        CURLOPT_HTTPHEADER     => [
            'X-API-KEY: ' . SERPER_KEY,
            'Content-Type: application/json',
        ],
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT        => 12,
    ]);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if (!$resp || $code < 200 || $code >= 300) return null;
    return json_decode($resp, true);
}

function serperPreco(string $priceStr): float {
    $c = preg_replace('/[R$\s\x{A0}]/u', '', $priceStr);
    $c = str_replace('.', '', $c);
    $c = str_replace(',', '.', $c);
    return (float) preg_replace('/[^\d.]/', '', $c);
}
