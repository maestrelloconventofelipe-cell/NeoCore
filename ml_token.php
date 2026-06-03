<?php
/**
 * NeoCore — ml_token.php
 * Gera token via Client Credentials do Mercado Livre
 */

define('ML_CLIENT_ID',     '6506635129478740');
define('ML_CLIENT_SECRET', 'GWEJmg9c47LtTZrDTTTaKGsqoDZC0FMf');
define('TOKEN_CACHE_FILE', __DIR__ . '/includes/ml_token_cache.json');

function getMLToken(): ?string {
    // 1. Verifica cache
    if (file_exists(TOKEN_CACHE_FILE)) {
        $cache = json_decode(file_get_contents(TOKEN_CACHE_FILE), true);
        if (!empty($cache['access_token']) && time() < ($cache['expires_at'] - 60)) {
            return $cache['access_token'];
        }
    }

    // 2. Gera novo token
    $ch = curl_init('https://api.mercadolibre.com/oauth/token');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'grant_type'    => 'client_credentials',
            'client_id'     => ML_CLIENT_ID,
            'client_secret' => ML_CLIENT_SECRET,
        ]),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);

    $body  = curl_exec($ch);
    $errno = curl_errno($ch);
    $http  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($errno || $http !== 200) return null;

    $data = json_decode($body, true);
    if (empty($data['access_token'])) return null;

    // 3. Salva cache
    $data['expires_at'] = time() + ($data['expires_in'] ?? 21600);
    @mkdir(dirname(TOKEN_CACHE_FILE), 0755, true);
    file_put_contents(TOKEN_CACHE_FILE, json_encode($data));

    return $data['access_token'];
}

