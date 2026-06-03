// =============================================================
// app.js — Lógica principal da calculadora tributária
// Relaciona NCM → IBPT (alíquotas) → CEST (substituição)
// conforme Lei de Transparência Tributária nº 12.741/2012
// =============================================================

function normalizarNCM(ncm) {
  return String(ncm).replace(/[.\-\s]/g, "").trim();
}

function formatarNCM(ncm) {
  const s = normalizarNCM(ncm);
  if (s.length === 8) return `${s.slice(0, 4)}.${s.slice(4, 6)}.${s.slice(6, 8)}`;
  return ncm;
}

function formatarMoeda(valor) {
  return valor.toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
}

function formatarPct(valor) {
  return `${valor.toFixed(2)}%`;
}

function corCarga(total) {
  if (total >= 40) return "#dc2626";
  if (total >= 20) return "#ea580c";
  if (total >= 10) return "#d97706";
  return "#059669";
}

function rotuloNivel(total) {
  if (total >= 40) return "Muito Alta";
  if (total >= 20) return "Alta";
  if (total >= 10) return "Moderada";
  return "Baixa";
}

function buscarNCM() {
  const input = document.getElementById("ncm-input").value.trim();
  const valor = parseFloat(document.getElementById("valor-input").value) || 0;
  const origem = document.getElementById("origem-select").value;

  if (!input) { exibirAlerta("Informe o código NCM para consultar."); return; }

  const ncmDigitos = normalizarNCM(input);
  let produto =
    IBPT_TABLE.find((p) => normalizarNCM(p.ncm) === ncmDigitos) ||
    (ncmDigitos.length >= 4
      ? IBPT_TABLE.find((p) => normalizarNCM(p.ncm).startsWith(ncmDigitos.slice(0, 4)))
      : null);

  if (!produto) {
    exibirErro(`NCM <strong>${input}</strong> não encontrado.`, "Verifique o código e tente novamente.");
    return;
  }

  const cest = CEST_TABLE.find((c) => normalizarNCM(c.ncm) === normalizarNCM(produto.ncm));
  renderizarResultado(produto, cest, valor, origem);
}

function calcularTributos(produto, valor, origem) {
  const federal  = origem === "importado" ? produto.importados : produto.nacional;
  const estadual = produto.estadual;
  const municipal = produto.municipal;
  const total = federal + estadual + municipal;
  return {
    federal, estadual, municipal, total,
    vFederal:  valor * (federal  / 100),
    vEstadual: valor * (estadual / 100),
    vMunicipal:valor * (municipal/ 100),
    vTotal:    valor * (total    / 100),
  };
}

const CATALOGO = [
  { ncm: '85171231', categoria: 'smartphones', nome: 'Smartphone Samsung Galaxy S24', modelo: 'Galaxy S24 · 256GB', icone: '📱', precoRef: 3499, img: '', gradient: 'linear-gradient(135deg, #4338CA 0%, #7C3AED 100%)' },
  { ncm: '85171231', categoria: 'smartphones', nome: 'iPhone 15 Pro', modelo: '128GB · Titânio', icone: '📱', precoRef: 7499, img: '', gradient: 'linear-gradient(135deg, #374151 0%, #1F2937 100%)' },
  { ncm: '85171231', categoria: 'smartphones', nome: 'Motorola Edge 50 Pro', modelo: 'Edge 50 Pro · 256GB', icone: '📱', precoRef: 2199, img: '', gradient: 'linear-gradient(135deg, #6366F1 0%, #4338CA 100%)' },
  { ncm: '84713012', categoria: 'notebooks', nome: 'Notebook Dell Inspiron 15', modelo: 'Core i5 · 8GB · SSD 512GB', icone: '💻', precoRef: 2799, img: '', gradient: 'linear-gradient(135deg, #1D4ED8 0%, #1E40AF 100%)' },
  { ncm: '84713012', categoria: 'notebooks', nome: 'MacBook Air M2', modelo: 'M2 · 8GB · SSD 256GB', icone: '💻', precoRef: 8499, img: '', gradient: 'linear-gradient(135deg, #374151 0%, #6B7280 100%)' },
  { ncm: '84713012', categoria: 'notebooks', nome: 'Notebook Lenovo IdeaPad', modelo: 'Core i7 · 16GB · SSD 512GB', icone: '💻', precoRef: 3299, img: '', gradient: 'linear-gradient(135deg, #BE185D 0%, #9D174D 100%)' },
  { ncm: '84714190', categoria: 'desktops', nome: 'PC Gamer NEOX Elite', modelo: 'Ryzen 5 · RTX 3060 · 16GB', icone: '🖥️', precoRef: 4999, img: '', gradient: 'linear-gradient(135deg, #7C3AED 0%, #4C1D95 100%)' },
  { ncm: '84714190', categoria: 'desktops', nome: 'iMac 24" M3', modelo: 'M3 · 8GB · SSD 256GB', icone: '🖥️', precoRef: 12999, img: '', gradient: 'linear-gradient(135deg, #0EA5E9 0%, #0284C7 100%)' },
  { ncm: '84713019', categoria: 'tablets', nome: 'iPad 10ª Geração', modelo: '64GB · Wi-Fi · Azul', icone: '📲', precoRef: 3599, img: '', gradient: 'linear-gradient(135deg, #0891B2 0%, #0E7490 100%)' },
  { ncm: '84713019', categoria: 'tablets', nome: 'Samsung Galaxy Tab S9', modelo: '256GB · Wi-Fi + 5G', icone: '📲', precoRef: 4299, img: '', gradient: 'linear-gradient(135deg, #4338CA 0%, #3730A3 100%)' },
  { ncm: '85287200', categoria: 'tvs', nome: 'Smart TV Samsung 55" QLED', modelo: '4K · 55" · QLED · Wi-Fi', icone: '📺', precoRef: 2899, img: '', gradient: 'linear-gradient(135deg, #0F172A 0%, #1E3A5F 100%)' },
  { ncm: '85287200', categoria: 'tvs', nome: 'LG OLED evo 65"', modelo: '4K · 65" · OLED · webOS', icone: '📺', precoRef: 7499, img: '', gradient: 'linear-gradient(135deg, #1C1917 0%, #292524 100%)' },
  { ncm: '85198129', categoria: 'audio', nome: 'Sony WH-1000XM5', modelo: 'Over-ear · ANC · Bluetooth', icone: '🎧', precoRef: 1499, img: '', gradient: 'linear-gradient(135deg, #0D9488 0%, #0F766E 100%)' },
  { ncm: '85198129', categoria: 'audio', nome: 'AirPods Pro 2ª Geração', modelo: 'In-ear · ANC · USB-C', icone: '🎧', precoRef: 1799, img: '', gradient: 'linear-gradient(135deg, #6B7280 0%, #4B5563 100%)' },
  { ncm: '85182100', categoria: 'audio', nome: 'JBL PartyBox 110', modelo: 'Caixa de Som · 160W · BT', icone: '🔊', precoRef: 1299, img: '', gradient: 'linear-gradient(135deg, #F97316 0%, #EA580C 100%)' },
  { ncm: '84716054', categoria: 'perifericos', nome: 'Logitech MX Master 3S', modelo: 'Mouse · Sem Fio · 8000 DPI', icone: '🖱️', precoRef: 499, img: '', gradient: 'linear-gradient(135deg, #64748B 0%, #475569 100%)' },
  { ncm: '84716052', categoria: 'perifericos', nome: 'Keychron K2 Pro', modelo: 'Teclado Mecânico · RGB · BT', icone: '⌨️', precoRef: 599, img: '', gradient: 'linear-gradient(135deg, #D97706 0%, #B45309 100%)' },
  { ncm: '84715010', categoria: 'perifericos', nome: 'Monitor LG UltraWide 34"', modelo: '34" · 144Hz · QHD · IPS', icone: '🖥', precoRef: 2199, img: '', gradient: 'linear-gradient(135deg, #BE123C 0%, #9F1239 100%)' },
  { ncm: '84717090', categoria: 'perifericos', nome: 'SSD Samsung T7 1TB', modelo: 'Externo · USB 3.2 · 1050MB/s', icone: '💾', precoRef: 399, img: '', gradient: 'linear-gradient(135deg, #0369A1 0%, #075985 100%)' },
  { ncm: '85258091', categoria: 'cameras', nome: 'Canon EOS R50', modelo: 'Mirrorless · 24.2MP · 4K', icone: '📷', precoRef: 4299, img: '', gradient: 'linear-gradient(135deg, #DC2626 0%, #B91C1C 100%)' },
  { ncm: '85258010', categoria: 'cameras', nome: 'GoPro Hero 12 Black', modelo: 'Action Cam · 5.3K · À prova d\'água', icone: '🎥', precoRef: 1899, img: '', gradient: 'linear-gradient(135deg, #16A34A 0%, #15803D 100%)' },
  { ncm: '95045000', categoria: 'games', nome: 'PlayStation 5 Slim', modelo: 'Console · 1TB SSD · 4K', icone: '🎮', precoRef: 3899, img: '', gradient: 'linear-gradient(135deg, #1D4ED8 0%, #1E40AF 100%)' },
  { ncm: '95045000', categoria: 'games', nome: 'Xbox Series X', modelo: 'Console · 1TB · 4K · Game Pass', icone: '🎮', precoRef: 4299, img: '', gradient: 'linear-gradient(135deg, #16A34A 0%, #166534 100%)' },
  { ncm: '95045000', categoria: 'games', nome: 'Nintendo Switch OLED', modelo: 'Console · Tela OLED · Portátil', icone: '🎮', precoRef: 2499, img: '', gradient: 'linear-gradient(135deg, #DC2626 0%, #9F1239 100%)' },
  { ncm: '85176294', categoria: 'wearables', nome: 'Apple Watch Series 9', modelo: '45mm · GPS · Alumínio', icone: '⌚', precoRef: 3299, img: '', gradient: 'linear-gradient(135deg, #374151 0%, #1F2937 100%)' },
  { ncm: '85176294', categoria: 'wearables', nome: 'Galaxy Watch 6 Classic', modelo: '47mm · BT · Aço Inox', icone: '⌚', precoRef: 1899, img: '', gradient: 'linear-gradient(135deg, #1E3A5F 0%, #1D4ED8 100%)' },
  { ncm: '84433190', categoria: 'impressoras', nome: 'HP DeskJet 4152e', modelo: 'Jato de Tinta · Wi-Fi · Multifuncional', icone: '🖨️', precoRef: 399, img: '', gradient: 'linear-gradient(135deg, #0369A1 0%, #075985 100%)' },
  { ncm: '84433190', categoria: 'impressoras', nome: 'Epson EcoTank L3250', modelo: 'Tanque de Tinta · Wi-Fi · USB', icone: '🖨️', precoRef: 799, img: '', gradient: 'linear-gradient(135deg, #065F46 0%, #064E3B 100%)' },
];

function gerarImgProduto(icone, gradient) {
  const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200">
    <defs><linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="${gradient.match(/#[0-9a-fA-F]{3,6}/g)?.[0] || '#6366F1'}"/>
      <stop offset="100%" stop-color="${gradient.match(/#[0-9a-fA-F]{3,6}/g)?.[1] || '#7C3AED'}"/>
    </linearGradient></defs>
    <rect width="200" height="200" fill="url(#g)"/>
    <text x="100" y="120" font-size="72" text-anchor="middle" dominant-baseline="middle">${icone}</text>
  </svg>`;
  try { return 'data:image/svg+xml;base64,' + btoa(unescape(encodeURIComponent(svg))); }
  catch { return ''; }
}

function renderizarCatalogo(filtro = 'todos') {
  const grid = document.getElementById("catalog-grid");
  if (!grid) return;

  const lista = filtro === 'todos' ? CATALOGO : CATALOGO.filter(i => i.categoria === filtro);

  if (lista.length === 0) {
    grid.innerHTML = '<p style="color:var(--neo-text-sec);grid-column:1/-1;text-align:center;padding:2rem">Nenhum produto nesta categoria.</p>';
    return;
  }

  grid.innerHTML = lista.map((item) => {
    const idx = CATALOGO.indexOf(item);
    const produto = IBPT_TABLE.find(p => normalizarNCM(p.ncm) === normalizarNCM(item.ncm));
    const totalNac = produto ? produto.nacional + produto.estadual + produto.municipal : 0;
    const cor = corCarga(totalNac);

    return `
      <div class="catalog-card" onclick="selecionarCatalogo(${idx})">
        <div class="catalog-img-wrap">
          <div class="catalog-img-bg" style="background:${item.gradient}"></div>
          ${item.img
            ? `<img src="${item.img}" alt="${item.nome}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">`
            : ''
          }
          <span class="catalog-emoji-fallback" style="${item.img ? 'display:none' : ''}">${item.icone}</span>
        </div>
        <div class="catalog-body">
          <div class="catalog-nome">${item.nome}</div>
          ${item.modelo ? `<div style="font-size:.72rem;color:var(--neo-text-lt);margin-top:-.15rem">${item.modelo}</div>` : ''}
          <span class="catalog-ncm-tag">NCM ${formatarNCM(item.ncm)}</span>
          <div class="catalog-preco">${formatarMoeda(item.precoRef)}</div>
          <div class="catalog-preco-label">Preço de referência</div>
          <div class="catalog-tributo" style="color:${cor}">~${formatarPct(totalNac)} em tributos</div>
          <div class="catalog-btns">
            <button class="catalog-btn">Ver Tributos →</button>
            <button class="catalog-btn-buy" onclick="event.stopPropagation();adicionarAoCarrinho(${idx})">🛒 Comprar</button>
          </div>
        </div>
      </div>`;
  }).join('');
}

function selecionarCatalogo(idx) {
  const item = CATALOGO[idx];
  document.getElementById("ncm-input").value = formatarNCM(item.ncm);
  document.getElementById("valor-input").value = item.precoRef;
  document.getElementById("origem-select").value = "nacional";
  buscarNCM();
  document.querySelector(".search-section").scrollIntoView({ behavior: "smooth" });
}

// ── Busca NeoCore (Google Shopping via Serper) ────────────────
let _mlCache = [];

async function buscarMercadoLivre() {
  const termo = document.getElementById("ml-input").value.trim();
  if (termo.length < 2) { exibirAlerta("Digite ao menos 2 letras para buscar."); return; }

  const btn     = document.getElementById("btn-ml-search");
  const section = document.getElementById("results-section");

  btn.disabled    = true;
  btn.textContent = "Buscando...";

  section.innerHTML = `
    <div class="result-container loading-box">
      <div class="loading-spinner"></div>
      <p>Buscando "${termo}"…</p>
    </div>`;
  section.classList.remove("hidden");

  try {
    // ── Busca APENAS no Serper (Google Shopping) ──────────────
    const res = await fetch(`buscar_produtos.php?q=${encodeURIComponent(termo)}&fonte=ml`);

    if (!res.ok) throw new Error(`Erro HTTP ${res.status}`);

    const data = await res.json();

    // Se não veio nenhum produto, mostra mensagem amigável
    if (!data.produtos || data.produtos.length === 0) {
      exibirErro(
        `Nenhum produto encontrado para <strong>"${termo}"</strong>.`,
        "Tente um termo diferente, como o nome completo do produto ou modelo."
      );
      return;
    }

    _mlCache = data.produtos;
    renderizarResultadosML(data.produtos, termo);

  } catch (err) {
    exibirErro(
      "Não foi possível buscar produtos.",
      "Verifique se o XAMPP está rodando e tente novamente."
    );
  } finally {
    btn.disabled    = false;
    btn.textContent = "Buscar Eletrônico";
  }
}

function detectarNCM(titulo) {
  const t = titulo.toLowerCase();
  for (const m of KEYWORD_NCM_MAP) {
    if (m.keywords.some((kw) => t.includes(kw))) return m.ncm;
  }
  return null;
}

function renderizarResultadosML(items, termo) {
  _mlCache = items;

  const cards = items.map((item, idx) => {
    const titulo   = item.titulo   ?? '';
    const thumb    = (item.imagem  ?? '').replace("http:", "https:");
    const link     = item.link     ?? '#';
    const preco    = item.preco    ?? 0;
    const vendedor = item.vendedor ?? '';

    const ncm      = detectarNCM(titulo);
    const produto  = ncm ? IBPT_TABLE.find(p => normalizarNCM(p.ncm) === ncm) : null;
    const totalNac = produto ? produto.nacional + produto.estadual + produto.municipal : null;
    const cor      = produto ? corCarga(totalNac) : "var(--neo-text-sec)";
    const precoLabel = formatarMoeda(preco);

    return `
      <div class="neo-search-card" ${link !== '#' ? `onclick="window.open('${link}','_blank')"` : ''} style="${link !== '#' ? 'cursor:pointer' : ''}">
        <div class="neo-search-img-wrap">
          ${thumb
            ? `<img src="${thumb}" alt="${titulo.replace(/"/g,'')}" loading="lazy" onerror="this.style.display='none'">`
            : `<span style="font-size:2rem">📦</span>`
          }
        </div>
        <div class="neo-search-body">
          ${vendedor ? `<div class="neo-search-loja">${vendedor}</div>` : ''}
          <div class="neo-search-titulo">${titulo}</div>
          <div class="neo-search-preco">${precoLabel}</div>
          ${produto
            ? `<div class="neo-search-tax">
                 <span class="badge badge-ncm">NCM ${formatarNCM(produto.ncm)}</span>
                 <span style="font-size:.72rem;font-weight:700;color:${cor}">~${formatarPct(totalNac)} tributos</span>
               </div>`
            : `<div class="ml-sem-ncm">NCM não identificado</div>`
          }
        </div>
        <div class="neo-search-footer">
          ${link !== '#'
            ? `<a href="${link}" target="_blank" rel="noopener" class="neo-search-link" onclick="event.stopPropagation()">Ver produto ↗</a>`
            : ''
          }
          ${produto
            ? `<button class="btn-ml-calcular" onclick="event.stopPropagation();selecionarProdutoML(${idx})">Calcular Tributos</button>`
            : `<button class="btn-ml-calcular btn-ml-manual" onclick="event.stopPropagation();abrirSeletorNCM(${idx})">Selecionar NCM</button>`
          }
        </div>
      </div>`;
  }).join('');

  const section = document.getElementById("results-section");
  section.innerHTML = `
    <div class="result-container">
      <div class="ml-header">
        <div>
          <h2>Resultados NeoCore</h2>
          <p style="color:var(--neo-text-sec);font-size:.9rem;margin-top:.25rem">
            "${termo}" — ${items.length} produto(s) encontrados
          </p>
        </div>
        <button class="btn-secondary" onclick="limpar()">← Nova Consulta</button>
      </div>
      <div class="neo-search-grid">${cards}</div>
    </div>`;
  section.classList.remove("hidden");
  section.scrollIntoView({ behavior: "smooth" });
}

async function selecionarProdutoML(idx) {
  const item   = _mlCache[idx];
  const titulo = item.titulo ?? '';
  const thumb  = (item.imagem ?? '').replace('http:', 'https:');
  const ncmCode = detectarNCM(titulo);
  const origem  = document.getElementById('origem-select').value;

  const produto = ncmCode ? IBPT_TABLE.find(p => normalizarNCM(p.ncm) === normalizarNCM(ncmCode)) : null;
  if (!produto) { abrirSeletorNCM(idx); return; }

  const cest = CEST_TABLE.find(c => normalizarNCM(c.ncm) === normalizarNCM(produto.ncm));
  renderizarResultadoML(titulo, item.preco ?? 0, thumb, produto, cest, origem);
}

function abrirSeletorNCM(idx) {
  const item   = _mlCache[idx];
  const thumb  = (item.imagem ?? '').replace("http:", "https:");
  const titulo = item.titulo ?? '';
  const opcoes = IBPT_TABLE.map(p =>
    `<option value="${p.ncm}">${formatarNCM(p.ncm)} — ${p.descricao}</option>`
  ).join("");

  const section = document.getElementById("results-section");
  section.innerHTML = `
    <div class="result-container">
      <h2 style="color:var(--neo-text);margin-bottom:.75rem">Selecionar NCM</h2>
      <div style="display:flex;gap:1rem;align-items:center;margin-bottom:1.25rem;flex-wrap:wrap">
        ${thumb ? `<img src="${thumb}" style="width:70px;height:70px;object-fit:contain;border-radius:8px;background:#F5F4FF" />` : ''}
        <p style="color:var(--neo-text-sec);font-size:.9rem;flex:1">${titulo}</p>
      </div>
      <div class="input-group" style="max-width:600px;margin-bottom:1.25rem">
        <label for="ncm-manual-select">Selecione o NCM mais próximo do produto</label>
        <select id="ncm-manual-select" style="padding:.65rem .9rem;border:1.5px solid var(--neo-border);border-radius:8px;font-size:.9rem">
          ${opcoes}
        </select>
      </div>
      <div style="display:flex;gap:.75rem">
        <button onclick="confirmarNCMManual(${idx})">Calcular Tributos</button>
        <button class="btn-secondary" onclick="limpar()">← Cancelar</button>
      </div>
    </div>`;
  section.classList.remove("hidden");
  section.scrollIntoView({ behavior: "smooth" });
}

function confirmarNCMManual(idx) {
  const item    = _mlCache[idx];
  const ncm     = document.getElementById("ncm-manual-select").value;
  const produto = IBPT_TABLE.find(p => normalizarNCM(p.ncm) === normalizarNCM(ncm));
  if (!produto) return;
  const cest   = CEST_TABLE.find(c => normalizarNCM(c.ncm) === normalizarNCM(ncm));
  const origem = document.getElementById("origem-select").value;
  const thumb  = (item.imagem ?? '').replace("http:", "https:");
  renderizarResultadoML(item.titulo ?? '', item.preco ?? 0, thumb, produto, cest, origem);
}

function renderizarResultadoML(tituloML, precoML, thumbML, produto, cest, origem) {
  const t = calcularTributos(produto, precoML, origem);
  const cor = corCarga(t.total);
  const nivel = rotuloNivel(t.total);
  const vLiquido = precoML - t.vTotal;
  const pctLiquido = Math.max(0, 100 - t.total);

  const section = document.getElementById("results-section");
  section.innerHTML = `
    <div class="result-container">
      <div class="ml-produto-topo">
        ${thumbML ? `<img class="ml-produto-img" src="${thumbML}" alt="" />` : ''}
        <div class="ml-produto-dados">
          <div class="ml-produto-nome">${tituloML}</div>
          <div class="ml-produto-preco">${formatarMoeda(precoML)}</div>
          <div class="badges">
            <span class="badge badge-ncm">NCM ${formatarNCM(produto.ncm)}</span>
            ${cest ? `<span class="badge badge-cest">CEST ${cest.cest}</span>` : ""}
            ${origem === "importado" ? `<span class="badge badge-import">Importado</span>` : ""}
          </div>
        </div>
        <div class="carga-badge" style="border-color:${cor};color:${cor}">
          <div class="carga-pct" style="color:${cor}">${formatarPct(t.total)}</div>
          <div class="carga-nivel" style="color:${cor}">Carga ${nivel}</div>
        </div>
      </div>

      <div class="valor-final-card" style="border-color:${cor}">
        <div class="vf-header"><span class="card-icon">💳</span><h3>Composição do Preço</h3></div>
        <div class="vf-linha vf-total"><span>Preço encontrado</span><span>${formatarMoeda(precoML)}</span></div>
        <div class="vf-detalhe">
          <div class="vf-linha">
            <span>└─ Tributos embutidos</span>
            <span style="color:${cor}">${formatarMoeda(t.vTotal)} <small>(${formatarPct(t.total)})</small></span>
          </div>
          <div class="vf-linha vf-liquido">
            <span>└─ Valor líquido (sem tributos)</span>
            <span class="vf-valor-liq">${formatarMoeda(vLiquido)}</span>
          </div>
        </div>
        <div class="vf-barra"><div class="vf-barra-tributo" style="width:${Math.min(t.total,100)}%;background:${cor}"></div></div>
        <div class="vf-legenda">
          <span style="color:${cor}">■ Tributos ${formatarPct(t.total)}</span>
          <span style="color:#059669">■ Produto líquido ${formatarPct(pctLiquido)}</span>
        </div>
      </div>

      <div class="cards-grid">
        <div class="card">
          <div class="card-header"><span class="card-icon">📊</span><h3>Alíquotas IBPT — ${produto.descricao}</h3></div>
          <table class="rate-table">
            <thead><tr><th>Esfera</th><th>Tipo de Tributo</th><th>Alíquota</th><th>Valor</th></tr></thead>
            <tbody>
              <tr><td>Federal</td><td>II, IPI, PIS, COFINS${origem === "importado" ? " + II" : ""}</td><td class="rate-val">${formatarPct(t.federal)}</td><td class="rate-val">${formatarMoeda(t.vFederal)}</td></tr>
              <tr><td>Estadual</td><td>ICMS</td><td class="rate-val">${formatarPct(t.estadual)}</td><td class="rate-val">${formatarMoeda(t.vEstadual)}</td></tr>
              <tr><td>Municipal</td><td>ISS</td><td class="rate-val">${formatarPct(t.municipal)}</td><td class="rate-val">${formatarMoeda(t.vMunicipal)}</td></tr>
            </tbody>
            <tfoot>
              <tr class="total-row" style="color:${cor}">
                <td colspan="2"><strong>Total Aproximado</strong></td>
                <td class="rate-val"><strong>${formatarPct(t.total)}</strong></td>
                <td class="rate-val"><strong>${formatarMoeda(t.vTotal)}</strong></td>
              </tr>
            </tfoot>
          </table>
          <p class="card-note">Fonte: Tabela IBPT 2024 · Versão 24.1.A</p>
        </div>

        <div class="card ${cest ? "card-cest" : ""}">
          <div class="card-header"><span class="card-icon">🔄</span><h3>Substituição Tributária (CEST)</h3></div>
          ${cest
            ? `<div class="cest-info">
                 <div class="cest-code-box">${cest.cest}</div>
                 <div class="cest-segment"><span class="label">Segmento:</span> ${cest.segmento}</div>
                 <div class="cest-desc">${cest.descricao}</div>
                 <div class="cest-alert"><strong>⚠ Atenção:</strong> Este produto está sujeito ao regime de Substituição Tributária.</div>
               </div>`
            : `<div class="no-cest">
                 <p>✅ Este produto <strong>não foi identificado</strong> no regime de Substituição Tributária (CEST).</p>
                 <p class="card-note">Consulte a legislação do seu estado (Convênio ICMS 142/2018).</p>
               </div>`
          }
        </div>
      </div>

      <div class="transparency-label">
        <div class="transparency-header">
          <span class="transparency-title">Etiqueta de Transparência Tributária</span>
          <span class="law-badge">Lei nº 12.741/2012</span>
        </div>
        <div class="transparency-body">
          <p>Tributos aproximados conforme a <strong>Lei nº 12.741/2012</strong>:</p>
          <div class="transparency-values">
            <div class="tv-item"><div class="tv-label">Preço Pago</div><div class="tv-value">${formatarMoeda(precoML)}</div></div>
            <div class="tv-item"><div class="tv-label">Tributos Embutidos</div><div class="tv-value" style="color:${cor}">${formatarMoeda(t.vTotal)}</div></div>
            <div class="tv-item"><div class="tv-label">Valor Líquido</div><div class="tv-value" style="color:#059669">${formatarMoeda(vLiquido)}</div></div>
          </div>
          <div class="transparency-breakdown">
            <div class="tb-item"><span>Federal</span><span>${formatarPct(t.federal)}</span></div>
            <div class="tb-item"><span>Estadual (ICMS)</span><span>${formatarPct(t.estadual)}</span></div>
            <div class="tb-item"><span>Municipal (ISS)</span><span>${formatarPct(t.municipal)}</span></div>
          </div>
          <p class="transparency-source">Fonte: IBPT · NCM ${formatarNCM(produto.ncm)}</p>
        </div>
      </div>

      <div class="action-buttons">
        <button class="btn-secondary" onclick="limpar()">← Nova Consulta</button>
      </div>
    </div>`;
  section.classList.remove("hidden");
  section.scrollIntoView({ behavior: "smooth" });
}

function renderizarResultado(produto, cest, valor, origem) {
  const t = calcularTributos(produto, valor, origem);
  const cor = corCarga(t.total);
  const nivel = rotuloNivel(t.total);
  const temValor = valor > 0;

  const section = document.getElementById("results-section");
  section.innerHTML = `
    <div class="result-container">
      <div class="result-header">
        <div class="result-title">
          <h2>${produto.descricao}</h2>
          <div class="badges">
            <span class="badge badge-ncm">NCM ${formatarNCM(produto.ncm)}</span>
            ${cest ? `<span class="badge badge-cest">CEST ${cest.cest}</span>` : ""}
            ${origem === "importado" ? `<span class="badge badge-import">Importado</span>` : ""}
          </div>
        </div>
        <div class="carga-badge" style="border-color:${cor};color:${cor}">
          <div class="carga-pct" style="color:${cor}">${formatarPct(t.total)}</div>
          <div class="carga-nivel" style="color:${cor}">Carga ${nivel}</div>
        </div>
      </div>

      <div class="cards-grid">
        <div class="card">
          <div class="card-header"><span class="card-icon">📊</span><h3>Alíquotas IBPT</h3></div>
          <table class="rate-table">
            <thead><tr><th>Esfera</th><th>Tipo de Tributo</th><th>Alíquota</th></tr></thead>
            <tbody>
              <tr><td>Federal</td><td>II, IPI, PIS, COFINS${origem === "importado" ? " + II" : ""}</td><td class="rate-val">${formatarPct(t.federal)}</td></tr>
              <tr><td>Estadual</td><td>ICMS</td><td class="rate-val">${formatarPct(t.estadual)}</td></tr>
              <tr><td>Municipal</td><td>ISS</td><td class="rate-val">${formatarPct(t.municipal)}</td></tr>
            </tbody>
            <tfoot><tr class="total-row" style="color:${cor}"><td colspan="2"><strong>Total Aproximado</strong></td><td class="rate-val"><strong>${formatarPct(t.total)}</strong></td></tr></tfoot>
          </table>
          <p class="card-note">Fonte: Tabela IBPT 2024 · Versão 24.1.A</p>
        </div>

        ${temValor ? `
        <div class="card">
          <div class="card-header"><span class="card-icon">💰</span><h3>Tributos sobre ${formatarMoeda(valor)}</h3></div>
          <table class="rate-table">
            <thead><tr><th>Esfera</th><th>Alíquota</th><th>Valor</th></tr></thead>
            <tbody>
              <tr><td>Federal</td><td>${formatarPct(t.federal)}</td><td class="rate-val">${formatarMoeda(t.vFederal)}</td></tr>
              <tr><td>Estadual</td><td>${formatarPct(t.estadual)}</td><td class="rate-val">${formatarMoeda(t.vEstadual)}</td></tr>
              <tr><td>Municipal</td><td>${formatarPct(t.municipal)}</td><td class="rate-val">${formatarMoeda(t.vMunicipal)}</td></tr>
            </tbody>
            <tfoot><tr class="total-row" style="color:${cor}"><td><strong>Total</strong></td><td><strong>${formatarPct(t.total)}</strong></td><td class="rate-val"><strong>${formatarMoeda(t.vTotal)}</strong></td></tr></tfoot>
          </table>
        </div>` : ''}

        <div class="card ${cest ? "card-cest" : ""}">
          <div class="card-header"><span class="card-icon">🔄</span><h3>Substituição Tributária (CEST)</h3></div>
          ${cest
            ? `<div class="cest-info">
                 <div class="cest-code-box">${cest.cest}</div>
                 <div class="cest-segment"><span class="label">Segmento:</span> ${cest.segmento}</div>
                 <div class="cest-desc">${cest.descricao}</div>
                 <div class="cest-alert"><strong>⚠ Atenção:</strong> Este produto está sujeito ao regime de Substituição Tributária. O ICMS é recolhido antecipadamente pelo fabricante ou importador.</div>
               </div>`
            : `<div class="no-cest">
                 <p>✅ Este produto <strong>não foi identificado</strong> no regime de Substituição Tributária (CEST).</p>
                 <p class="card-note">Consulte a legislação do seu estado (Convênio ICMS 142/2018).</p>
               </div>`
          }
        </div>
      </div>

      ${temValor ? `
      <div class="valor-final-card" style="border-color:${cor}">
        <div class="vf-header"><span class="card-icon">💳</span><h3>Composição do Preço</h3></div>
        <div class="vf-linha vf-total"><span>Preço pago</span><span>${formatarMoeda(valor)}</span></div>
        <div class="vf-detalhe">
          <div class="vf-linha"><span>└─ Tributos embutidos</span><span style="color:${cor}">${formatarMoeda(t.vTotal)} <small>(${formatarPct(t.total)})</small></span></div>
          <div class="vf-linha vf-liquido"><span>└─ Valor líquido (sem tributos)</span><span class="vf-valor-liq">${formatarMoeda(valor - t.vTotal)}</span></div>
        </div>
        <div class="vf-barra"><div class="vf-barra-tributo" style="width:${Math.min(t.total,100)}%;background:${cor}"></div></div>
        <div class="vf-legenda">
          <span style="color:${cor}">■ Tributos ${formatarPct(t.total)}</span>
          <span style="color:#059669">■ Produto líquido ${formatarPct(Math.max(0,100-t.total))}</span>
        </div>
      </div>

      <div class="transparency-label">
        <div class="transparency-header">
          <span class="transparency-title">Etiqueta de Transparência Tributária</span>
          <span class="law-badge">Lei nº 12.741/2012</span>
        </div>
        <div class="transparency-body">
          <p>Tributos aproximados conforme a <strong>Lei da Transparência Tributária (Lei nº 12.741/2012)</strong>:</p>
          <div class="transparency-values">
            <div class="tv-item"><div class="tv-label">Valor em Tributos</div><div class="tv-value" style="color:${cor}">${formatarMoeda(t.vTotal)}</div></div>
            <div class="tv-item"><div class="tv-label">Percentual Total</div><div class="tv-value" style="color:${cor}">${formatarPct(t.total)}</div></div>
          </div>
          <div class="transparency-breakdown">
            <div class="tb-item"><span>Federal</span><span>${formatarPct(t.federal)}</span></div>
            <div class="tb-item"><span>Estadual (ICMS)</span><span>${formatarPct(t.estadual)}</span></div>
            <div class="tb-item"><span>Municipal (ISS)</span><span>${formatarPct(t.municipal)}</span></div>
          </div>
          <p class="transparency-source">Fonte: IBPT — NCM ${formatarNCM(produto.ncm)}</p>
        </div>
      </div>` : ''}

      <div class="action-buttons">
        <button class="btn-secondary" onclick="limpar()">← Nova Consulta</button>
      </div>
    </div>`;
  section.classList.remove("hidden");
  section.scrollIntoView({ behavior: "smooth" });
}

function selecionarProduto(ncm) {
  document.getElementById("ncm-input").value = formatarNCM(ncm);
  buscarNCM();
}

function exibirErro(titulo, detalhe) {
  const section = document.getElementById("results-section");
  section.innerHTML = `
    <div class="result-container">
      <div class="error-box">
        <div class="error-icon">🔍</div>
        <h3>${titulo}</h3>
        <p>${detalhe}</p>
        <button class="btn-secondary" onclick="limpar()">← Voltar</button>
      </div>
    </div>`;
  section.classList.remove("hidden");
  section.scrollIntoView({ behavior: "smooth" });
}

function exibirAlerta(msg) {
  const existing = document.querySelector(".inline-alert");
  if (existing) existing.remove();
  const el = document.createElement("div");
  el.className = "inline-alert";
  el.textContent = msg;
  document.querySelector(".search-card").appendChild(el);
  setTimeout(() => el.remove(), 3000);
}

function limpar() {
  document.getElementById("ncm-input").value = "";
  document.getElementById("valor-input").value = "";
  document.getElementById("ml-input").value = "";
  document.getElementById("origem-select").value = "nacional";
  _mlCache = [];
  const section = document.getElementById("results-section");
  section.innerHTML = "";
  section.classList.add("hidden");
  const alert = document.querySelector(".inline-alert");
  if (alert) alert.remove();
  window.scrollTo({ top: 0, behavior: "smooth" });
}

// ── Carrinho ──────────────────────────────────────────────────
let CARRINHO = [];

function adicionarAoCarrinho(idx) {
  const item    = CATALOGO[idx];
  const produto = IBPT_TABLE.find(p => normalizarNCM(p.ncm) === normalizarNCM(item.ncm));
  const cest    = CEST_TABLE.find(c => normalizarNCM(c.ncm) === normalizarNCM(item.ncm));
  const existente = CARRINHO.findIndex(c => c.nome === item.nome && c.ncm === item.ncm);
  if (existente >= 0) {
    CARRINHO[existente].quantidade++;
  } else {
    CARRINHO.push({
      nome: item.nome, modelo: item.modelo, ncm: item.ncm, icone: item.icone,
      preco: item.precoRef, quantidade: 1, origem: 'nacional',
      federal: produto?.nacional ?? 0, estadual: produto?.estadual ?? 0,
      municipal: produto?.municipal ?? 0, importados: produto?.importados ?? 0,
      cest: cest?.cest ?? null, cest_segmento: cest?.segmento ?? null,
    });
  }
  atualizarBadge();
  abrirCarrinho();
  renderizarCarrinho();
}

function removerDoCarrinho(idx) { CARRINHO.splice(idx, 1); renderizarCarrinho(); atualizarBadge(); }
function alterarQuantidade(idx, delta) { CARRINHO[idx].quantidade = Math.max(1, CARRINHO[idx].quantidade + delta); renderizarCarrinho(); }

function atualizarBadge() {
  const total = CARRINHO.reduce((s, i) => s + i.quantidade, 0);
  document.querySelectorAll('.cart-badge').forEach(b => {
    b.textContent = total;
    b.style.display = total > 0 ? 'flex' : 'none';
  });
}

function abrirCarrinho() {
  document.getElementById('cart-sidebar').classList.add('open');
  document.getElementById('cart-overlay').classList.add('show');
}

function fecharCarrinho() {
  document.getElementById('cart-sidebar').classList.remove('open');
  document.getElementById('cart-overlay').classList.remove('show');
}

function renderizarCarrinho() {
  const body   = document.getElementById('cart-body');
  const footer = document.getElementById('cart-footer');
  if (CARRINHO.length === 0) {
    body.innerHTML = '<div class="cart-empty"><span>🛒</span><p>Seu carrinho está vazio</p></div>';
    footer.style.display = 'none';
    return;
  }
  let totalProd = 0, totalTrib = 0;
  body.innerHTML = CARRINHO.map((item, idx) => {
    const t = calcularTributos(
      { nacional: item.federal, importados: item.importados, estadual: item.estadual, municipal: item.municipal },
      item.preco, item.origem
    );
    totalProd += item.preco * item.quantidade;
    totalTrib += t.vTotal  * item.quantidade;
    return `
      <div class="cart-item">
        <div class="cart-item-icon">${item.icone}</div>
        <div class="cart-item-info">
          <div class="cart-item-nome">${item.nome}</div>
          <div class="cart-item-detalhe">${formatarMoeda(item.preco)} · NCM ${formatarNCM(item.ncm)}</div>
          <div class="cart-item-trib">~${formatarPct(t.total)} em tributos · ${formatarMoeda(t.vTotal * item.quantidade)}</div>
        </div>
        <div class="cart-item-controls">
          <button class="cart-qty-btn" onclick="alterarQuantidade(${idx},-1)">−</button>
          <span class="cart-qty">${item.quantidade}</span>
          <button class="cart-qty-btn" onclick="alterarQuantidade(${idx},1)">+</button>
          <button class="cart-remove" onclick="removerDoCarrinho(${idx})" title="Remover">✕</button>
        </div>
      </div>`;
  }).join('');
  document.getElementById('cart-total').textContent    = formatarMoeda(totalProd);
  document.getElementById('cart-tributos').textContent = formatarMoeda(totalTrib);
  footer.style.display = 'block';
}

function abrirCheckout() {
  fecharCarrinho();
  document.getElementById('checkout-modal').classList.add('open');
  document.getElementById('checkout-overlay').classList.add('show');
}

function fecharCheckout() {
  document.getElementById('checkout-modal').classList.remove('open');
  document.getElementById('checkout-overlay').classList.remove('show');
}

function maskCPF(v) {
  return v.replace(/\D/g,'')
    .replace(/(\d{3})(\d)/,'$1.$2')
    .replace(/(\d{3})(\d)/,'$1.$2')
    .replace(/(\d{3})(\d{1,2})$/,'$1-$2')
    .slice(0,14);
}

async function finalizarPedido() {
  const nome     = document.getElementById('checkout-nome').value.trim();
  const cpf      = document.getElementById('checkout-cpf').value.trim();
  const email    = document.getElementById('checkout-email').value.trim();
  const endereco = document.getElementById('checkout-endereco').value.trim();
  const erro     = document.getElementById('checkout-erro');
  erro.textContent = '';
  if (!nome || !cpf || !email) { erro.textContent = 'Preencha nome, CPF e e-mail para continuar.'; return; }
  const btn = document.getElementById('btn-finalizar');
  btn.disabled = true;
  btn.textContent = 'Processando…';
  try {
    const res  = await fetch('checkout.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ comprador: { nome, cpf, email, endereco }, itens: CARRINHO }),
    });
    const data = await res.json();
    if (!res.ok || data.erro) throw new Error(data.erro || 'Erro ao processar pedido');
    CARRINHO = [];
    atualizarBadge();
    fecharCheckout();
    window.open(`nota-fiscal.php?id=${data.pedido_id}`, '_blank');
  } catch (err) {
    erro.textContent = err.message;
  } finally {
    btn.disabled = false;
    btn.textContent = 'Finalizar Compra e Emitir NF →';
  }
}

// ── Inicialização ─────────────────────────────────────────────
document.addEventListener("DOMContentLoaded", () => {
  renderizarCatalogo();

  const ncmInput = document.getElementById("ncm-input");
  const mlInput  = document.getElementById("ml-input");

  ncmInput.addEventListener("keypress", (e) => { if (e.key === "Enter") buscarNCM(); });
  mlInput.addEventListener("keypress",  (e) => { if (e.key === "Enter") buscarMercadoLivre(); });

  ncmInput.addEventListener("input", () => {
    const val = normalizarNCM(ncmInput.value);
    if (val.length === 8) ncmInput.value = formatarNCM(val);
  });

  const cpfInput = document.getElementById('checkout-cpf');
  if (cpfInput) cpfInput.addEventListener('input', () => { cpfInput.value = maskCPF(cpfInput.value); });
});