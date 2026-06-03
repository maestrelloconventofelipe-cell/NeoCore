<?php
/**
 * NeoCore — buscar_imagens.php
 * Busca imagens dos produtos via Serper.dev (Google Images)
 * Uso: buscar_imagens.php          → todas as imagens
 *      buscar_imagens.php?q=iPhone → só esse produto
 */
require_once __DIR__ . '/includes/serper.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$CATALOGO = [
  'Smartphone Samsung Galaxy S24', 'iPhone 15 Pro', 'Motorola Edge 50 Pro',
  'Notebook Dell Inspiron 15', 'MacBook Air M2', 'Notebook Lenovo IdeaPad',
  'PC Gamer NEOX Elite', 'iMac 24" M3', 'iPad 10ª Geração',
  'Samsung Galaxy Tab S9', 'Smart TV Samsung 55" QLED', 'LG OLED evo 65"',
  'Sony WH-1000XM5', 'AirPods Pro 2ª Geração', 'JBL PartyBox 110',
  'Logitech MX Master 3S', 'Keychron K2 Pro', 'Monitor LG UltraWide 34"',
  'SSD Samsung T7 1TB', 'Canon EOS R50', 'GoPro Hero 12 Black',
  'PlayStation 5 Slim', 'Xbox Series X', 'Nintendo Switch OLED',
  'Apple Watch Series 9', 'Galaxy Watch 6 Classic', 'HP DeskJet 4152e',
  'Epson EcoTank L3250',
];

$filtro = trim($_GET['q'] ?? '');
if ($filtro) {
  $fl = mb_strtolower($filtro);
  $CATALOGO = array_filter($CATALOGO, fn($n) => str_contains(mb_strtolower($n), $fl));
}

function buscarImagemSerper(string $nome): ?string {
  $data = serperPost('/images', [
    'q'   => $nome . ' produto foto oficial',
    'gl'  => 'br',
    'hl'  => 'pt-br',
    'num' => 5,
  ]);
  if (empty($data['images'])) return null;

  // Prefere imagens quadradas ou com dimensões razoáveis
  foreach ($data['images'] as $img) {
    $url = $img['imageUrl'] ?? '';
    $w   = $img['imageWidth']  ?? 0;
    $h   = $img['imageHeight'] ?? 0;
    if (!$url) continue;
    if ($w >= 200 && $h >= 200) return $url;
  }
  return $data['images'][0]['imageUrl'] ?? null;
}

$resultado = [];
$erros     = [];

foreach ($CATALOGO as $nome) {
  $img = buscarImagemSerper($nome);
  $resultado[$nome] = $img;
  if (!$img) $erros[] = $nome;
  usleep(200_000); // 200ms entre chamadas
}

echo json_encode([
  'sucesso'         => true,
  'total'           => count($resultado),
  'encontradas'     => count(array_filter($resultado)),
  'nao_encontradas' => $erros,
  'imagens'         => $resultado,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
