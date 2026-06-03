<?php
require_once __DIR__ . '/includes/config.php';

function ncm(string $v): string {
    $s = preg_replace('/[.\-\s]/', '', $v);
    return strlen($s) === 8
        ? substr($s,0,4).'.'.substr($s,4,2).'.'.substr($s,6,2)
        : $v;
}
function brl(float $v): string { return 'R$ ' . number_format($v, 2, ',', '.'); }
function pct(float $v): string { return number_format($v, 2, ',', '.') . '%'; }

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { http_response_code(400); die('<p>Pedido inválido.</p>'); }

$pdo = conectarDB();

$pedido = $pdo->prepare('SELECT * FROM pedidos WHERE id = ?');
$pedido->execute([$id]);
$pedido = $pedido->fetch();
if (!$pedido) { http_response_code(404); die('<p>Pedido não encontrado.</p>'); }

$itens = $pdo->prepare('SELECT * FROM itens_pedido WHERE pedido_id = ? ORDER BY id');
$itens->execute([$id]);
$itens = $itens->fetchAll();

// Totais por esfera
$totFed = $totEst = $totMun = 0.0;
foreach ($itens as $it) {
    $vl     = $it['preco_unitario'] * $it['quantidade'];
    $totFed += $vl * $it['aliq_federal']   / 100;
    $totEst += $vl * $it['aliq_estadual']  / 100;
    $totMun += $vl * $it['aliq_municipal'] / 100;
}

$pctTotal = $pedido['subtotal'] > 0
    ? ($pedido['total_tributos'] / $pedido['subtotal']) * 100
    : 0;

$ncmsUnicos = array_unique(array_map(fn($i) => ncm($i['ncm']), $itens));
$dataEmissao = date('d/m/Y H:i:s', strtotime($pedido['emitido_em']));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NF-e <?= htmlspecialchars($pedido['numero_nf']) ?> — NeoCore</title>
  <link rel="stylesheet" href="css/notafiscal.css"/>
</head>
<body>

  <!-- Barra de ações (oculta na impressão) -->
  <div class="nf-actions no-print">
    <a href="index.php" class="nf-btn-back">← Voltar à loja</a>
    <button class="nf-btn-print" onclick="window.print()">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
        <rect x="6" y="14" width="12" height="8"/>
      </svg>
      Imprimir / Salvar PDF
    </button>
  </div>

  <div class="nf-doc">

    <!-- ══════════════════════════════════════════════
         CABEÇALHO — Emitente + Identificação NF
    ══════════════════════════════════════════════ -->
    <div class="nf-cabecalho">
      <div class="nf-emitente">
        <div class="nf-emit-logo">
          <svg viewBox="0 0 32 32" fill="none">
            <path d="M6 26 L16 6 L26 26" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M10 20 L22 20" stroke="white" stroke-width="3" stroke-linecap="round"/>
            <circle cx="16" cy="6" r="2.5" fill="white"/>
          </svg>
          <span>NeoCore</span>
        </div>
        <div class="nf-emit-nome">NeoCore Comércio Eletrônico Ltda.</div>
        <div class="nf-emit-dado"><strong>CNPJ:</strong> 00.000.000/0001-00</div>
        <div class="nf-emit-dado"><strong>IE:</strong> ISENTO &nbsp;|&nbsp; <strong>IM:</strong> 123456-7</div>
        <div class="nf-emit-dado">Av. Paulista, 1000 – Bela Vista</div>
        <div class="nf-emit-dado">São Paulo / SP &nbsp;·&nbsp; CEP 01310-100</div>
      </div>

      <div class="nf-identificacao">
        <div class="nf-tipo-doc">NOTA FISCAL ELETRÔNICA</div>
        <div class="nf-numero-nf">NF-e Nº <?= htmlspecialchars($pedido['numero_nf']) ?></div>
        <div class="nf-data-emissao">Emissão: <?= $dataEmissao ?></div>
        <div class="nf-badge-demo">DOCUMENTO DEMONSTRATIVO<br><small>Sem validade fiscal — Projeto Acadêmico</small></div>
      </div>
    </div>

    <!-- ══════════════════════════════════════════════
         DESTINATÁRIO
    ══════════════════════════════════════════════ -->
    <div class="nf-bloco nf-destinatario">
      <div class="nf-bloco-titulo">DESTINATÁRIO / REMETENTE</div>
      <div class="nf-dest-grid">
        <div class="nf-dest-campo nf-dest-nome">
          <span class="nf-label">Nome / Razão Social</span>
          <span class="nf-valor"><?= htmlspecialchars($pedido['nome_comprador']) ?></span>
        </div>
        <div class="nf-dest-campo">
          <span class="nf-label">CPF / CNPJ</span>
          <span class="nf-valor"><?= htmlspecialchars($pedido['cpf_comprador']) ?></span>
        </div>
        <div class="nf-dest-campo">
          <span class="nf-label">E-mail</span>
          <span class="nf-valor"><?= htmlspecialchars($pedido['email_comprador']) ?></span>
        </div>
        <?php if ($pedido['endereco']): ?>
        <div class="nf-dest-campo nf-dest-end">
          <span class="nf-label">Endereço</span>
          <span class="nf-valor"><?= htmlspecialchars($pedido['endereco']) ?></span>
        </div>
        <?php endif; ?>
        <div class="nf-dest-campo">
          <span class="nf-label">Status</span>
          <span class="nf-valor nf-status-pago">&#10003; PAGO (Simulado)</span>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════════════════════════
         PRODUTOS / SERVIÇOS
    ══════════════════════════════════════════════ -->
    <div class="nf-bloco">
      <div class="nf-bloco-titulo">DADOS DOS PRODUTOS / SERVIÇOS</div>
      <table class="nf-tabela-itens">
        <thead>
          <tr>
            <th class="nf-th-num">#</th>
            <th class="nf-th-desc">Descrição do Produto / Serviço</th>
            <th>NCM</th>
            <th>CEST</th>
            <th>Origem</th>
            <th class="nf-th-num">Qtd</th>
            <th class="nf-th-val">Vl. Unit.</th>
            <th class="nf-th-val">Vl. Total</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($itens as $n => $it):
          $vl     = $it['preco_unitario'] * $it['quantidade'];
          $vFed   = $vl * $it['aliq_federal']   / 100;
          $vEst   = $vl * $it['aliq_estadual']  / 100;
          $vMun   = $vl * $it['aliq_municipal'] / 100;
          $aliqTot = $it['aliq_federal'] + $it['aliq_estadual'] + $it['aliq_municipal'];
          $fedLabel = $it['origem'] === 'importado' ? 'II, IPI, PIS, COFINS + II' : 'II, IPI, PIS, COFINS';
        ?>
          <tr class="nf-tr-item">
            <td class="nf-td-num"><?= $n + 1 ?></td>
            <td class="nf-td-desc">
              <div class="nf-item-nome"><?= htmlspecialchars($it['produto_nome']) ?></div>
              <?php if ($it['produto_modelo']): ?>
              <div class="nf-item-modelo"><?= htmlspecialchars($it['produto_modelo']) ?></div>
              <?php endif; ?>
            </td>
            <td><span class="nf-badge-ncm"><?= ncm($it['ncm']) ?></span></td>
            <td>
              <?php if ($it['cest']): ?>
                <span class="nf-badge-cest"><?= htmlspecialchars($it['cest']) ?></span>
              <?php else: ?>
                <span class="nf-na">—</span>
              <?php endif; ?>
            </td>
            <td class="nf-td-origem"><?= ucfirst($it['origem']) ?></td>
            <td class="nf-td-num"><?= $it['quantidade'] ?></td>
            <td class="nf-td-val"><?= brl($it['preco_unitario']) ?></td>
            <td class="nf-td-val nf-td-vltotal"><?= brl($vl) ?></td>
          </tr>
          <!-- Linha de tributos por item -->
          <tr class="nf-tr-trib">
            <td></td>
            <td colspan="7">
              <div class="nf-trib-row">
                <div class="nf-trib-cel nf-trib-fed">
                  <div class="nf-trib-esfera">Federal</div>
                  <div class="nf-trib-desc"><?= $fedLabel ?></div>
                  <div class="nf-trib-aliq"><?= pct($it['aliq_federal']) ?></div>
                  <div class="nf-trib-vl"><?= brl($vFed) ?></div>
                </div>
                <div class="nf-trib-cel nf-trib-est">
                  <div class="nf-trib-esfera">Estadual</div>
                  <div class="nf-trib-desc">ICMS</div>
                  <div class="nf-trib-aliq"><?= pct($it['aliq_estadual']) ?></div>
                  <div class="nf-trib-vl"><?= brl($vEst) ?></div>
                </div>
                <div class="nf-trib-cel nf-trib-mun">
                  <div class="nf-trib-esfera">Municipal</div>
                  <div class="nf-trib-desc">ISS</div>
                  <div class="nf-trib-aliq"><?= pct($it['aliq_municipal']) ?></div>
                  <div class="nf-trib-vl"><?= brl($vMun) ?></div>
                </div>
                <div class="nf-trib-cel nf-trib-total-item">
                  <div class="nf-trib-esfera">Total Tributos</div>
                  <div class="nf-trib-desc">IBPT 2024</div>
                  <div class="nf-trib-aliq"><?= pct($aliqTot) ?></div>
                  <div class="nf-trib-vl nf-trib-vl-dest"><?= brl($it['valor_tributos']) ?></div>
                </div>
                <?php if ($it['cest']): ?>
                <div class="nf-trib-cest-nota">
                  ST — CEST <?= htmlspecialchars($it['cest']) ?>
                  <?= $it['cest_segmento'] ? ': ' . htmlspecialchars($it['cest_segmento']) : '' ?>
                  — Substituição Tributária (ICMS recolhido antecipadamente)
                </div>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- ══════════════════════════════════════════════
         CÁLCULO DOS IMPOSTOS (IBPT)
    ══════════════════════════════════════════════ -->
    <div class="nf-bloco nf-bloco-impostos">
      <div class="nf-bloco-titulo">CÁLCULO DO IMPOSTO — Fonte: IBPT 2024 v24.1.A (Tributos Aproximados)</div>
      <div class="nf-impostos-grid">
        <div class="nf-imp-cel">
          <div class="nf-imp-esfera">Federal</div>
          <div class="nf-imp-tributos">II · IPI · PIS · COFINS</div>
          <div class="nf-imp-valor"><?= brl($totFed) ?></div>
        </div>
        <div class="nf-imp-cel nf-imp-est">
          <div class="nf-imp-esfera">Estadual</div>
          <div class="nf-imp-tributos">ICMS</div>
          <div class="nf-imp-valor"><?= brl($totEst) ?></div>
        </div>
        <div class="nf-imp-cel nf-imp-mun">
          <div class="nf-imp-esfera">Municipal</div>
          <div class="nf-imp-tributos">ISS</div>
          <div class="nf-imp-valor"><?= brl($totMun) ?></div>
        </div>
        <div class="nf-imp-cel nf-imp-total">
          <div class="nf-imp-esfera">TOTAL TRIBUTOS</div>
          <div class="nf-imp-tributos"><?= pct($pctTotal) ?> do valor</div>
          <div class="nf-imp-valor nf-imp-valor-dest"><?= brl($pedido['total_tributos']) ?></div>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════════════════════════
         TOTAIS
    ══════════════════════════════════════════════ -->
    <div class="nf-bloco nf-bloco-totais">
      <div class="nf-totais">
        <div class="nf-totais-linha">
          <span>Subtotal dos produtos</span>
          <span><?= brl($pedido['subtotal']) ?></span>
        </div>
        <div class="nf-totais-linha nf-totais-trib">
          <span>Tributos embutidos (~<?= pct($pctTotal) ?>)</span>
          <span><?= brl($pedido['total_tributos']) ?></span>
        </div>
        <div class="nf-totais-linha nf-totais-final">
          <span>TOTAL DA NOTA</span>
          <span><?= brl($pedido['total']) ?></span>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════════════════════════
         TRANSPARÊNCIA — Lei 12.741/2012
    ══════════════════════════════════════════════ -->
    <div class="nf-bloco nf-transparencia">
      <div class="nf-bloco-titulo">INFORMAÇÕES COMPLEMENTARES — LEI Nº 12.741/2012 (TRANSPARÊNCIA TRIBUTÁRIA)</div>
      <p>
        Conforme determinado pela Lei da Transparência Tributária (<strong>Lei nº 12.741/2012</strong>), informamos que
        o valor aproximado dos tributos incidentes sobre os produtos desta nota corresponde a
        <strong><?= brl($pedido['total_tributos']) ?></strong> (aprox. <strong><?= pct($pctTotal) ?></strong>
        do valor total), sendo:
        Federal (II/IPI/PIS/COFINS): <strong><?= brl($totFed) ?></strong>;
        Estadual (ICMS): <strong><?= brl($totEst) ?></strong>;
        Municipal (ISS): <strong><?= brl($totMun) ?></strong>.
        Fonte: Tabela IBPT 2024, Versão 24.1.A.
      </p>
      <p class="nf-trans-ncm">
        NCM(s) identificado(s): <strong><?= implode(', ', $ncmsUnicos) ?></strong>.
        <?php foreach ($itens as $it): if ($it['cest']): ?>
          CEST <strong><?= htmlspecialchars($it['cest']) ?></strong>
          (<?= htmlspecialchars($it['cest_segmento'] ?? '') ?>):
          produto sujeito ao regime de Substituição Tributária —
          o ICMS é recolhido antecipadamente pelo fabricante/importador,
          conforme Convênio ICMS 142/2018.
        <?php endif; endforeach; ?>
      </p>
    </div>

    <!-- ══════════════════════════════════════════════
         RODAPÉ
    ══════════════════════════════════════════════ -->
    <div class="nf-rodape">
      <div>Pedido <strong><?= htmlspecialchars($pedido['numero_nf']) ?></strong> · <?= $dataEmissao ?></div>
      <div>NeoCore Comércio Eletrônico Ltda. · CNPJ 00.000.000/0001-00</div>
      <div>Projeto Acadêmico — Este documento não possui validade fiscal. Dados tributários: IBPT 2024 v24.1.A · Convênio ICMS 142/2018.</div>
    </div>

  </div><!-- /nf-doc -->
</body>
</html>
