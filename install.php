<?php
// Script de instalação — cria as tabelas de pedidos
// Acesse via browser: http://localhost/projetoevandro3.0/install.php
// APAGUE este arquivo após executar!
require_once __DIR__ . '/includes/config.php';

$pdo = conectarDB();
$erros = [];
$ok    = [];

$tabelas = [
  'pedidos' => "
    CREATE TABLE IF NOT EXISTS pedidos (
      id              INT            AUTO_INCREMENT PRIMARY KEY,
      usuario_id      INT            NULL,
      numero_nf       VARCHAR(25)    NOT NULL DEFAULT '',
      nome_comprador  VARCHAR(150)   NOT NULL,
      cpf_comprador   VARCHAR(14)    NOT NULL,
      email_comprador VARCHAR(150)   NOT NULL,
      endereco        VARCHAR(300)   NULL,
      subtotal        DECIMAL(10,2)  NOT NULL DEFAULT 0,
      total_tributos  DECIMAL(10,2)  NOT NULL DEFAULT 0,
      total           DECIMAL(10,2)  NOT NULL DEFAULT 0,
      status          ENUM('pago','cancelado') DEFAULT 'pago',
      emitido_em      TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
      INDEX idx_pedido_usuario (usuario_id),
      INDEX idx_pedido_nf (numero_nf)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

  'itens_pedido' => "
    CREATE TABLE IF NOT EXISTS itens_pedido (
      id              INT            AUTO_INCREMENT PRIMARY KEY,
      pedido_id       INT            NOT NULL,
      produto_nome    VARCHAR(200)   NOT NULL,
      produto_modelo  VARCHAR(200)   NULL,
      ncm             VARCHAR(10)    NOT NULL,
      cest            VARCHAR(15)    NULL,
      cest_segmento   VARCHAR(100)   NULL,
      quantidade      SMALLINT       NOT NULL DEFAULT 1,
      preco_unitario  DECIMAL(10,2)  NOT NULL,
      origem          ENUM('nacional','importado') DEFAULT 'nacional',
      aliq_federal    DECIMAL(5,2)   NOT NULL DEFAULT 0,
      aliq_estadual   DECIMAL(5,2)   NOT NULL DEFAULT 0,
      aliq_municipal  DECIMAL(5,2)   NOT NULL DEFAULT 0,
      aliq_total      DECIMAL(5,2)   NOT NULL DEFAULT 0,
      valor_tributos  DECIMAL(10,2)  NOT NULL DEFAULT 0,
      CONSTRAINT fk_item_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
];

foreach ($tabelas as $nome => $sql) {
  try {
    $pdo->exec($sql);
    $ok[] = "✅ Tabela <strong>$nome</strong> criada/verificada com sucesso.";
  } catch (PDOException $e) {
    $erros[] = "❌ Erro ao criar <strong>$nome</strong>: " . htmlspecialchars($e->getMessage());
  }
}

$todas = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>NeoCore Install</title>
<style>
  body { font-family: system-ui, sans-serif; background: #F5F4FF; padding: 2rem; color: #1E1B4B; }
  .box { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 24px rgba(99,102,241,.15); }
  h1 { color: #4F46E5; margin-bottom: 1.5rem; }
  .msg { padding: .6rem .9rem; border-radius: 6px; margin: .4rem 0; font-size: .9rem; }
  .ok  { background: #ECFDF5; border: 1px solid #A7F3D0; }
  .err { background: #FEF2F2; border: 1px solid #FECACA; }
  .tables { margin-top: 1rem; font-size: .85rem; color: #5B5C8A; }
  .warn { background: #FFFBEB; border: 1px solid #FDE68A; padding: .75rem 1rem; border-radius: 8px; margin-top: 1.5rem; font-size: .85rem; }
  a { color: #4F46E5; font-weight: 600; }
</style>
</head>
<body>
<div class="box">
  <h1>NeoCore — Instalação do Banco</h1>
  <?php foreach ($ok as $m): ?>
    <div class="msg ok"><?= $m ?></div>
  <?php endforeach; ?>
  <?php foreach ($erros as $m): ?>
    <div class="msg err"><?= $m ?></div>
  <?php endforeach; ?>
  <?php if (empty($erros)): ?>
    <div class="msg ok" style="margin-top:1rem;font-weight:700">
      ✅ Instalação concluída! Todas as tabelas estão prontas.
    </div>
  <?php endif; ?>
  <div class="tables">
    <strong>Tabelas no banco:</strong> <?= implode(', ', $todas) ?>
  </div>
  <div class="warn">
    ⚠ <strong>Apague este arquivo após instalar!</strong>
    Ele não deve ficar acessível em produção.<br>
    <a href="index.php">← Voltar à loja</a>
  </div>
</div>
</body>
</html>
