<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

iniciarSessao();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['erro' => 'Método não permitido']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['comprador'], $data['itens'])) {
    http_response_code(400);
    echo json_encode(['erro' => 'Dados inválidos']);
    exit;
}

$c    = $data['comprador'];
$itens = $data['itens'];

if (empty(trim((string)($c['nome'] ?? '')))
 || empty(trim((string)($c['cpf']  ?? '')))
 || empty(trim((string)($c['email'] ?? '')))) {
    http_response_code(422);
    echo json_encode(['erro' => 'Nome, CPF e e-mail são obrigatórios']);
    exit;
}

if (empty($itens)) {
    http_response_code(422);
    echo json_encode(['erro' => 'Carrinho vazio']);
    exit;
}

// Calcular totais e normalizar linhas
$subtotal      = 0.0;
$totalTributos = 0.0;
$linhas        = [];

foreach ($itens as $item) {
    $qty   = max(1, (int)($item['quantidade'] ?? 1));
    $preco = max(0.0, (float)($item['preco']    ?? 0));
    $fed   = (float)($item['federal']   ?? 0);
    $est   = (float)($item['estadual']  ?? 0);
    $mun   = (float)($item['municipal'] ?? 0);
    $aliq  = $fed + $est + $mun;
    $vlTot = $preco * $qty;
    $trib  = $vlTot * $aliq / 100;

    $subtotal      += $vlTot;
    $totalTributos += $trib;

    $linhas[] = [
        'nome'    => mb_substr(trim((string)($item['nome']    ?? '')), 0, 200),
        'modelo'  => mb_substr(trim((string)($item['modelo']  ?? '')), 0, 200),
        'ncm'     => preg_replace('/[.\-\s]/', '', trim((string)($item['ncm'] ?? ''))),
        'cest'    => $item['cest']          ? trim((string)$item['cest'])          : null,
        'cest_sg' => $item['cest_segmento'] ? trim((string)$item['cest_segmento']) : null,
        'origem'  => ($item['origem'] ?? '') === 'importado' ? 'importado' : 'nacional',
        'qty'     => $qty,
        'preco'   => $preco,
        'fed'     => $fed,
        'est'     => $est,
        'mun'     => $mun,
        'aliq'    => $aliq,
        'trib'    => $trib,
    ];
}

$pdo       = conectarDB();
$usuarioId = usuarioLogado() ? (int)$_SESSION['user_id'] : null;

$stmt = $pdo->prepare(
    'INSERT INTO pedidos
        (usuario_id, nome_comprador, cpf_comprador, email_comprador, endereco,
         subtotal, total_tributos, total)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    $usuarioId,
    trim((string)$c['nome']),
    trim((string)$c['cpf']),
    trim((string)$c['email']),
    trim((string)($c['endereco'] ?? '')),
    round($subtotal, 2),
    round($totalTributos, 2),
    round($subtotal, 2),
]);

$id  = (int)$pdo->lastInsertId();
$nfn = 'NF' . date('Ym') . str_pad($id, 6, '0', STR_PAD_LEFT);

$pdo->prepare('UPDATE pedidos SET numero_nf = ? WHERE id = ?')
    ->execute([$nfn, $id]);

$ins = $pdo->prepare(
    'INSERT INTO itens_pedido
        (pedido_id, produto_nome, produto_modelo, ncm, cest, cest_segmento,
         quantidade, preco_unitario, origem,
         aliq_federal, aliq_estadual, aliq_municipal, aliq_total, valor_tributos)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);

foreach ($linhas as $l) {
    $ins->execute([
        $id,
        $l['nome'],
        $l['modelo'] ?: null,
        $l['ncm'],
        $l['cest'],
        $l['cest_sg'],
        $l['qty'],
        round($l['preco'], 2),
        $l['origem'],
        round($l['fed'], 2),
        round($l['est'], 2),
        round($l['mun'], 2),
        round($l['aliq'], 2),
        round($l['trib'], 2),
    ]);
}

echo json_encode(['pedido_id' => $id, 'numero_nf' => $nfn]);
