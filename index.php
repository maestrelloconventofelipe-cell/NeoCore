<?php
require_once __DIR__ . '/includes/auth.php';
iniciarSessao();
$logado    = usuarioLogado();
$nomeUsuario = $logado ? nomeSessao() : '';
$inicialAvatar = $logado ? strtoupper(mb_substr($nomeUsuario, 0, 1)) : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
  
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NeoCore — Eletrônicos com Transparência Tributária</title>
  <link rel="stylesheet" href="css/neocore.css"/>
</head>
<body>

  <!-- ══════════════════════════════════════════════════════
       HEADER
  ══════════════════════════════════════════════════════ -->
  <header>
    <div class="header-top">

      <!-- Logo -->
      <a href="index.php" class="header-logo">
        <div class="header-logo-icon">
          <svg viewBox="0 0 32 32" fill="none">
            <path d="M6 26 L16 6 L26 26" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M10 20 L22 20" stroke="white" stroke-width="3" stroke-linecap="round"/>
            <circle cx="16" cy="6" r="2.5" fill="white"/>
          </svg>
        </div>
        <div class="header-logo-text">
          <span class="header-logo-name">NeoCore</span>
          <span class="header-logo-sub">E-commerce</span>
        </div>
      </a>

      <!-- Busca -->
      <div class="header-search">
        <input
          type="text"
          id="ml-input"
          placeholder="Buscar eletrônico…"
          autocomplete="off"
          onkeydown="if(event.key==='Enter') buscarMercadoLivre()"
        />
        <button onclick="buscarMercadoLivre()">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          Buscar
        </button>
      </div>

      <!-- Nav direita -->
      <nav class="header-nav">
        <?php if ($logado): ?>
          <div class="header-user">
            <div class="header-user-avatar"><?= $inicialAvatar ?></div>
            <span>Olá, <?= htmlspecialchars(explode(' ', $nomeUsuario)[0]) ?></span>
          </div>
          <a href="logout.php">Sair</a>
        <?php else: ?>
          <a href="login.php">Entrar</a>
          <a href="register.php" class="btn-login">Criar conta</a>
        <?php endif; ?>

        <button class="cart-toggle-btn" onclick="abrirCarrinho()" title="Meu carrinho">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
          </svg>
          <span class="cart-badge" style="display:none">0</span>
        </button>
      </nav>

    </div>

    <!-- Categorias -->
    <nav class="header-cats">
      <div class="header-cats-inner">
        <button class="cat-pill active" onclick="filtrarCategoria('todos')">
          <span class="cat-pill-icon">🏪</span> Todos
        </button>
        <button class="cat-pill" onclick="filtrarCategoria('smartphones')">
          <span class="cat-pill-icon">📱</span> Smartphones
        </button>
        <button class="cat-pill" onclick="filtrarCategoria('notebooks')">
          <span class="cat-pill-icon">💻</span> Notebooks
        </button>
        <button class="cat-pill" onclick="filtrarCategoria('desktops')">
          <span class="cat-pill-icon">🖥️</span> Desktops
        </button>
        <button class="cat-pill" onclick="filtrarCategoria('tablets')">
          <span class="cat-pill-icon">📲</span> Tablets
        </button>
        <button class="cat-pill" onclick="filtrarCategoria('tvs')">
          <span class="cat-pill-icon">📺</span> Smart TVs
        </button>
        <button class="cat-pill" onclick="filtrarCategoria('audio')">
          <span class="cat-pill-icon">🎧</span> Áudio
        </button>
        <button class="cat-pill" onclick="filtrarCategoria('perifericos')">
          <span class="cat-pill-icon">🖱️</span> Periféricos
        </button>
        <button class="cat-pill" onclick="filtrarCategoria('cameras')">
          <span class="cat-pill-icon">📷</span> Câmeras
        </button>
        <button class="cat-pill" onclick="filtrarCategoria('games')">
          <span class="cat-pill-icon">🎮</span> Games
        </button>
        <button class="cat-pill" onclick="filtrarCategoria('wearables')">
          <span class="cat-pill-icon">⌚</span> Wearables
        </button>
        <button class="cat-pill" onclick="filtrarCategoria('impressoras')">
          <span class="cat-pill-icon">🖨️</span> Impressoras
        </button>
      </div>
    </nav>
  </header>


  <main>

    <!-- ══════════════════════════════════════════════════════
         HERO
    ══════════════════════════════════════════════════════ -->
    <section class="hero">
      <div class="hero-content">
        <div class="hero-tag">⚡ Transparência Tributária · Lei 12.741/2012</div>
        <h1>Compre eletrônicos sabendo <span>quanto paga em impostos</span></h1>
        <p class="hero-desc">
          Na NeoCore, cada produto exibe os tributos embutidos no preço (IBPT, NCM e CEST).
          Você vê o custo real e o que vai para o governo.
        </p>
        <div class="hero-actions">
          <button class="btn-hero-primary" onclick="document.querySelector('.catalog-section').scrollIntoView({behavior:'smooth'})">
            Ver Produtos →
          </button>
          <button class="btn-hero-secondary" onclick="document.querySelector('.search-section').scrollIntoView({behavior:'smooth'})">
            Consultar NCM
          </button>
        </div>
      </div>

      <div class="hero-stats">
        <div class="hero-stat">
          <div class="hero-stat-value">12+</div>
          <div class="hero-stat-label">Categorias</div>
        </div>
        <div class="hero-stat">
          <div class="hero-stat-value">100%</div>
          <div class="hero-stat-label">Transparente</div>
        </div>
        <div class="hero-stat">
          <div class="hero-stat-value">IBPT</div>
          <div class="hero-stat-label">2024</div>
        </div>
      </div>
    </section>


    <!-- ══════════════════════════════════════════════════════
         CATÁLOGO
    ══════════════════════════════════════════════════════ -->
    <section class="catalog-section">
      <div class="section-title">
        <div class="section-title-line">
          <h2>Produtos em Destaque</h2>
          <span class="section-badge">IBPT 2024</span>
        </div>
        <a href="#" class="section-more">Ver todos →</a>
      </div>
      <div class="catalog-grid" id="catalog-grid"></div>
    </section>


    <!-- ══════════════════════════════════════════════════════
         BUSCA NCM / MERCADO LIVRE
    ══════════════════════════════════════════════════════ -->
    <section class="search-section">
      <div class="search-card">

        <div class="search-card-header">
          <div class="search-card-icon">📊</div>
          <div>
            <h2>Consultar Tributação por NCM</h2>
            <p>Informe o código NCM e o valor para ver os tributos exatos</p>
          </div>
        </div>

        <div class="search-group">
          <div class="input-group">
            <label for="ncm-input">Código NCM</label>
            <input
              type="text"
              id="ncm-input"
              placeholder="Ex: 8471.30.12"
              maxlength="10"
              autocomplete="off"
            />
          </div>
          <div class="input-group">
            <label for="valor-input">Valor do Produto (R$)</label>
            <input
              type="number"
              id="valor-input"
              placeholder="Ex: 1500,00"
              step="0.01"
              min="0"
            />
          </div>
          <div class="input-group">
            <label for="origem-select">Origem</label>
            <select id="origem-select">
              <option value="nacional">Nacional (fabricado no Brasil)</option>
              <option value="importado">Importado</option>
            </select>
          </div>
        </div>

        <div class="search-buttons">
          <button id="btn-search" onclick="buscarNCM()">Calcular Tributação</button>
          <button id="btn-clear"  onclick="limpar()">Limpar</button>
        </div>

        <!-- Busca NeoCore -->
        <div class="search-desc">
          <div class="ml-section-header">
            <label>Buscar produto eletrônico</label>
            <span class="ml-api-badge">Google Shopping</span>
          </div>
          <div class="desc-row">
            <input
              type="text"
              id="ml-input-card"
              placeholder="Ex: notebook dell, smartphone samsung…"
              autocomplete="off"
            />
            <button id="btn-ml-search" onclick="buscarMercadoLivreCard()">Buscar</button>
          </div>
          <p class="ml-hint">Busca o produto e calcula os tributos automaticamente via IBPT</p>
        </div>

      </div>
    </section>


    <!-- ══════════════════════════════════════════════════════
         RESULTADOS (preenchido pelo JS)
    ══════════════════════════════════════════════════════ -->
    <section id="results-section" class="hidden"></section>


    <!-- ══════════════════════════════════════════════════════
         INFORMATIVO
    ══════════════════════════════════════════════════════ -->
    <section class="info-section">
      <div class="section-title">
        <h2>Entenda os Tributos</h2>
      </div>
      <div class="info-grid">
        <div class="info-card">
          <span class="info-card-icon">🏷️</span>
          <h3>O que é NCM?</h3>
          <p>A <strong>Nomenclatura Comum do Mercosul</strong> é um código de 8 dígitos (ex: 8471.30.12) que classifica mercadorias para fins fiscais e aduaneiros. Toda nota fiscal precisa informar o NCM do produto.</p>
        </div>
        <div class="info-card">
          <span class="info-card-icon">📈</span>
          <h3>O que é IBPT?</h3>
          <p>O <strong>Instituto Brasileiro de Planejamento e Tributação</strong> publica alíquotas aproximadas de tributos (federal, estadual, municipal) por NCM. A <strong>Lei 12.741/2012</strong> exige que esses dados apareçam nos cupons fiscais.</p>
        </div>
        <div class="info-card">
          <span class="info-card-icon">🔄</span>
          <h3>O que é CEST?</h3>
          <p>O <strong>Código Especificador da Substituição Tributária</strong> identifica produtos com ICMS recolhido antecipadamente pelo fabricante, antes da venda final. Definido pelo Convênio ICMS 92/2015.</p>
        </div>
      </div>
    </section>

  </main>


  <!-- ══════════════════════════════════════════════════════
       FOOTER
  ══════════════════════════════════════════════════════ -->
  <footer>
    <div class="footer-inner">
      <div class="footer-brand">
        <a href="index.php" class="footer-logo">
          <div class="footer-logo-icon">
            <svg viewBox="0 0 32 32" fill="none">
              <path d="M6 26 L16 6 L26 26" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M10 20 L22 20" stroke="white" stroke-width="3" stroke-linecap="round"/>
            </svg>
          </div>
          <span class="footer-logo-name">NeoCore</span>
        </a>
        <p class="footer-desc">
          Plataforma de e-commerce com transparência tributária completa.
          Cada produto exibe IBPT, NCM e CEST conforme a Lei 12.741/2012.
        </p>
      </div>
      <div class="footer-col">
        <h4>Categorias</h4>
        <a href="#">Smartphones</a>
        <a href="#">Notebooks</a>
        <a href="#">Smart TVs</a>
        <a href="#">Câmeras</a>
        <a href="#">Games</a>
      </div>
      <div class="footer-col">
        <h4>Plataforma</h4>
        <a href="#">Calculadora NCM</a>
        <a href="#">Tabela IBPT</a>
        <a href="#">Consulta CEST</a>
        <a href="login.php">Minha Conta</a>
      </div>
      <div class="footer-col">
        <h4>Legal</h4>
        <a href="#">Lei 12.741/2012</a>
        <a href="#">Convênio ICMS 142/2018</a>
        <a href="#">Tabela IBPT 2024</a>
        <a href="#">Política de Privacidade</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2024 NeoCore — Projeto Acadêmico · Transparência Tributária</span>
      <span>Dados: IBPT 2024 v24.1.A · Convênio ICMS 142/2018</span>
    </div>
  </footer>


  <!-- ══════════════════════════════════════════════════════
       CARRINHO — Overlay + Sidebar
  ══════════════════════════════════════════════════════ -->
  <div id="cart-overlay" class="cart-overlay" onclick="fecharCarrinho()"></div>

  <aside id="cart-sidebar" class="cart-sidebar">
    <div class="cart-header">
      <h3>🛒 Meu Carrinho</h3>
      <button class="cart-close" onclick="fecharCarrinho()">✕</button>
    </div>
    <div id="cart-body" class="cart-body">
      <div class="cart-empty"><span>🛒</span><p>Seu carrinho está vazio</p></div>
    </div>
    <div id="cart-footer" class="cart-footer" style="display:none">
      <div class="cart-totais">
        <div class="cart-totais-linha">
          <span>Total dos produtos</span>
          <span id="cart-total">R$ 0,00</span>
        </div>
        <div class="cart-totais-linha cart-totais-trib">
          <span>Tributos embutidos (~)</span>
          <span id="cart-tributos">R$ 0,00</span>
        </div>
      </div>
      <button class="btn-checkout" onclick="abrirCheckout()">Finalizar Compra e Emitir NF →</button>
    </div>
  </aside>

  <!-- ══════════════════════════════════════════════════════
       CHECKOUT — Overlay + Modal
  ══════════════════════════════════════════════════════ -->
  <div id="checkout-overlay" class="cart-overlay" onclick="fecharCheckout()"></div>

  <div id="checkout-modal" class="checkout-modal">
    <div class="checkout-header">
      <h3>Finalizar Compra</h3>
      <button class="cart-close" onclick="fecharCheckout()">✕</button>
    </div>
    <div class="checkout-body">
      <div class="checkout-form">
        <div class="ck-group">
          <label for="checkout-nome">Nome completo *</label>
          <input type="text" id="checkout-nome" placeholder="Ex: João da Silva" autocomplete="name">
        </div>
        <div class="ck-group">
          <label for="checkout-cpf">CPF *</label>
          <input type="text" id="checkout-cpf" placeholder="000.000.000-00" maxlength="14" autocomplete="off">
        </div>
        <div class="ck-group">
          <label for="checkout-email">E-mail *</label>
          <input type="email" id="checkout-email" placeholder="joao@email.com" autocomplete="email">
        </div>
        <div class="ck-group">
          <label for="checkout-endereco">Endereço (opcional)</label>
          <input type="text" id="checkout-endereco" placeholder="Rua, número — Cidade/UF" autocomplete="street-address">
        </div>
      </div>
      <div id="checkout-erro" class="checkout-erro"></div>
      <div class="checkout-aviso">
        Este é um projeto acadêmico. Nenhum pagamento real será processado.
        Após confirmar, a nota fiscal será emitida automaticamente.
      </div>
      <button id="btn-finalizar" class="btn-finalizar" onclick="finalizarPedido()">
        Finalizar Compra e Emitir NF →
      </button>
    </div>
  </div>

  <script src="data.js"></script>
  <script src="app.js"></script>
  <script src="product-images.js"></script>
  <script src="images.js"></script>
  <script>
    // Sincroniza campo de busca do header ↔ card
    document.getElementById('ml-input').addEventListener('input', function() {
      document.getElementById('ml-input-card').value = this.value;
    });
    document.getElementById('ml-input-card').addEventListener('input', function() {
      document.getElementById('ml-input').value = this.value;
    });
    function buscarMercadoLivreCard() {
      document.getElementById('ml-input').value = document.getElementById('ml-input-card').value;
      buscarMercadoLivre();
    }

    // Filtro de categorias
    function filtrarCategoria(cat) {
      document.querySelectorAll('.cat-pill').forEach(b => b.classList.remove('active'));
      event.currentTarget.classList.add('active');
      renderizarCatalogo(cat);
    }
  </script>
</body>
</html>
