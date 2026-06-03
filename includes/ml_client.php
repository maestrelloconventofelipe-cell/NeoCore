<?php
/**
 * NeoCore — includes/ml_client.php
 * Helper compartilhado para autenticação e requisições na API do Mercado Livre.
 * Falha silenciosamente (retorna '' / null) quando credenciais não configuradas.
 */
require_once __DIR__ . '/config.php';

/**
 * Obtém token OAuth (client_credentials). Retorna '' se não configurado.
 * Cacheia no disco por ~6h para não bater no endpoint a cada request.
 */
function mlGetToken(): string {
    if (ML_APP_ID === 'SEU_APP_ID_AQUI') return '';

    $cache = sys_get_temp_dir() . '/ml_token_' . md5(ML_APP_ID) . '.json';
    if (file_exists($cache)) {
        $saved = json_decode(file_get_contents($cache), true);
        if ($saved && ($saved['expires_at'] ?? 0) > time() + 60) {
            return $saved['access_token'];
        }
    }

    $ch = curl_init('https://api.mercadolibre.com/oauth/token');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'grant_type'    => 'client_credentials',
            'client_id'     => ML_APP_ID,
            'client_secret' => ML_SECRET,
        ]),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT        => 10,
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if (!$body || $code !== 200) return '';
    $t = json_decode($body, true);
    if (empty($t['access_token'])) return '';

    $t['expires_at'] = time() + (int)($t['expires_in'] ?? 21600) - 600;
    file_put_contents($cache, json_encode($t));
    return $t['access_token'];
}

/**
 * GET autenticado para a API do ML. Retorna array decodificado ou null.
 */
function mlGet(string $url, string $token = ''): ?array {
    $headers = ['Accept: application/json'];
    if ($token) $headers[] = "Authorization: Bearer $token";

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_USERAGENT      => 'NeoCore/1.0',
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if (!$body || $code < 200 || $code >= 300) return null;
    return json_decode($body, true);
}
