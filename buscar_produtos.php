<?php
/**
 * NeoCore — buscar_produtos.php (v3 com Serper.dev)
 * Busca produtos no Google Shopping via Serper + Fake Store como complemento
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// ⚠️ Coloque sua chave do serper.dev aqui
define('SERPER_API_KEY', '78ba0f3b40266a9dc254a91bb4fd84f00f71894d');
define('FK_LIMITE', 6);
define('ML_LIMITE', 10);

$query  = trim($_GET['q']          ?? 'notebook');
$fonte  = strtolower($_GET['fonte'] ?? 'ambas');
$pagina = max(1, (int)($_GET['pagina'] ?? 1));

// ── Helper cURL ────────────────────────────────────────────────
function http_get(string $url): ?array {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_USERAGENT      => 'NeoCore/1.0',
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $body = curl_exec($ch);
    curl_close($ch);
    if (!$body) return null;
    return json_decode($body, true) ?? null;
}

// ── Busca Serper (Google Shopping BR) ─────────────────────────
function buscar_serper(string $query, int $limite): array {
    $ch = curl_init('https://google.serper.dev/shopping');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => [
            'X-API-KEY: ' . SERPER_API_KEY,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode([
            'q'   => $query,
            'gl'  => 'br',
            'hl'  => 'pt',
            'num' => $limite,
        ]),
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $body = curl_exec($ch);
    $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if (!$body || $http >= 400) {
        return ['produtos' => [], 'total' => 0,
                'erro' => "Serper retornou HTTP {$http} — verifique a chave API"];
    }

    $data = json_decode($body, true);
    if (empty($data['shopping'])) {
        return ['produtos' => [], 'total' => 0, 'erro' => 'Sem resultados no Google Shopping'];
    }

    $produtos = array_map(function($i) {
        // Extrai valor numérico do preço (ex: "R$ 2.999,00" → 2999.00)
        $precoStr = $i['price'] ?? '0';
        $precoNum = floatval(preg_replace('/[^0-9,.]/', '', str_replace('.', '', $precoStr)));
        // Converte vírgula decimal BR para ponto
        if (str_contains($precoStr, ',')) {
            $precoNum = floatval(str_replace(',', '.', preg_replace('/[^0-9,]/', '', $precoStr)));
        }

        return [
            'id'       => 'serper_' . md5($i['title'] ?? uniqid()),
            'fonte'    => 'google_shopping',
            'titulo'   => $i['title']    ?? 'Sem título',
            'preco'    => $precoNum,
            'moeda'    => 'BRL',
            'imagem'   => $i['imageUrl'] ?? '',
            'link'     => $i['link']     ?? '#',
            'vendedor' => $i['source']   ?? '',
            'estoque'  => 99,
        ];
    }, array_slice($data['shopping'], 0, $limite));

    return [
        'produtos' => $produtos,
        'total'    => count($data['shopping']),
        'erro'     => null,
    ];
}

// ── Busca Fake Store ───────────────────────────────────────────
function buscar_fakestore(string $query, int $limite): array {
    $data = http_get('https://fakestoreapi.com/products/category/electronics');
    if (!$data) return ['produtos' => [], 'total' => 0, 'erro' => 'Erro no Fake Store'];

    $q = strtolower($query);
    $filtrados = array_filter($data, fn($i) =>
        in_array($q, ['', 'notebook', 'eletronico', 'electronics']) ||
        str_contains(strtolower($i['title']       ?? ''), $q) ||
        str_contains(strtolower($i['description'] ?? ''), $q)
    );
    if (empty($filtrados)) $filtrados = $data;

    $produtos = array_map(fn($i) => [
        'id'        => 'fk_' . ($i['id'] ?? uniqid()),
        'fonte'     => 'fakestore',
        'titulo'    => $i['title']         ?? 'Sem título',
        'preco'     => (float)($i['price'] ?? 0),
        'moeda'     => 'USD',
        'imagem'    => $i['image']         ?? '',
        'link'      => '#',
        'vendedor'  => 'Demo',
        'estoque'   => 99,
        'avaliacao' => $i['rating']['rate'] ?? null,
        'descricao' => $i['description']   ?? '',
    ], array_slice(array_values($filtrados), 0, $limite));

    return ['produtos' => $produtos, 'total' => count($data), 'erro' => null];
}

// ── Execução ───────────────────────────────────────────────────
$resultado_ml = ['produtos' => [], 'total' => 0, 'erro' => null];
$resultado_fk = ['produtos' => [], 'total' => 0, 'erro' => null];

if (in_array($fonte, ['ml', 'ambas']))        $resultado_ml = buscar_serper($query, ML_LIMITE);
if (in_array($fonte, ['fakestore', 'ambas'])) $resultado_fk = buscar_fakestore($query, FK_LIMITE);

echo json_encode([
    'sucesso'  => true,
    'query'    => $query,
    'pagina'   => $pagina,
    'total_ml' => $resultado_ml['total'],
    'total_fk' => $resultado_fk['total'],
    'erros'    => array_filter([
        'ml'        => $resultado_ml['erro'],
        'fakestore' => $resultado_fk['erro'],
    ]),
    'produtos' => array_merge($resultado_ml['produtos'], $resultado_fk['produtos']),
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);