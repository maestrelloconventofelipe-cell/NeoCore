<?php
// =============================================================
// proxy.php — Proxy para API do Mercado Livre
// Endpoints: /sites/MLB/search · /items/{id} · /items/{id}/pictures
//
// Configure as credenciais em: includes/config.php
// =============================================================
require_once __DIR__ . '/includes/ml_client.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// Wrapper com erro amigável para o frontend (diferente do mlGetToken silencioso)
function getToken(): string {
    if (ML_APP_ID === 'SEU_APP_ID_AQUI') {
        http_response_code(503);
        echo json_encode([
            'error'   => 'Configure as credenciais do Mercado Livre em includes/config.php',
            'passo_1' => 'Acesse https://developers.mercadolivre.com.br e crie uma conta gratuita',
            'passo_2' => 'Clique em "Criar aplicação" e coloque http://localhost em URIs de redirect',
            'passo_3' => 'Copie App ID e Secret Key e cole em includes/config.php',
        ]);
        exit;
    }
    $token = mlGetToken();
    if (!$token) {
        http_response_code(502);
        echo json_encode(['error' => 'Credenciais inválidas ou expiradas. Verifique App ID e Secret em includes/config.php']);
        exit;
    }
    return $token;
}

function httpsUrl(string $url): string {
    return str_replace('http:', 'https:', $url);
}

$action = trim($_GET['action'] ?? 'search');

// ── GET /items/{item_id} + /items/{item_id}/pictures ──────────
if ($action === 'item') {
    $id = strtoupper(trim($_GET['id'] ?? ''));
    if (!preg_match('/^MLB\d+$/', $id)) {
        http_response_code(400);
        echo json_encode(['error' => 'ID inválido']);
        exit;
    }

    $token = getToken();

    $item = mlGet("https://api.mercadolibre.com/items/$id", $token);
    if (!$item) {
        http_response_code(502);
        echo json_encode(['error' => 'Item não encontrado']);
        exit;
    }

    $ncm = null;
    foreach ($item['attributes'] ?? [] as $attr) {
        if (strtoupper($attr['id'] ?? '') === 'NCM') {
            $ncm = preg_replace('/[.\s\-]/', '', trim($attr['value_name'] ?? ''));
            break;
        }
    }

    $pics    = mlGet("https://api.mercadolibre.com/items/$id/pictures", $token) ?? [];
    $imgUrls = array_values(array_filter(
        array_map(fn($p) => httpsUrl($p['url'] ?? ''), $pics)
    ));

    $bestImg = $imgUrls[0]
        ?? httpsUrl($item['pictures'][0]['url'] ?? $item['thumbnail'] ?? '');

    echo json_encode([
        'id'        => $item['id'],
        'title'     => $item['title'],
        'price'     => $item['price'],
        'permalink' => $item['permalink'],
        'thumbnail' => $bestImg,
        'pictures'  => $imgUrls,
        'ncm'       => $ncm,
    ]);
    exit;
}

// ── GET /sites/MLB/search?q={q} ───────────────────────────────
$q     = trim($_GET['q'] ?? '');
$limit = max(1, min((int)($_GET['limit'] ?? 8), 20));

if ($q === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Parâmetro q obrigatório']);
    exit;
}

$token = getToken();

$url  = 'https://api.mercadolibre.com/sites/MLB/search'
      . '?q='     . urlencode($q)
      . '&limit=' . $limit
      . '&category=MLB1000';

$data = mlGet($url, $token);

if (!$data) {
    http_response_code(502);
    echo json_encode(['error' => 'Não foi possível acessar a API do Mercado Livre']);
    exit;
}

foreach ($data['results'] ?? [] as &$r) {
    if (isset($r['thumbnail'])) $r['thumbnail'] = httpsUrl($r['thumbnail']);
}

echo json_encode($data);
