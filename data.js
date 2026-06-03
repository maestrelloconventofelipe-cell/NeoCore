// =============================================================
// NeoCore — Tabela IBPT, CEST, Catálogo e Mapeamento NCM
// Fonte: IBPT 2024 v24.1.A | Convênio ICMS 142/2018
// =============================================================

const IBPT_TABLE = [
  // ── Computadores e Periféricos ────────────────────────────
  { ncm: "84713012", descricao: "Computadores portáteis (notebooks, laptops)",      nacional: 16.98, importados: 20.18, estadual: 12.00, municipal: 0.00 },
  { ncm: "84714190", descricao: "Computadores Desktop e All-in-One",                nacional: 15.20, importados: 18.60, estadual: 12.00, municipal: 0.00 },
  { ncm: "84713019", descricao: "Tablets e iPads",                                  nacional: 14.35, importados: 17.90, estadual: 12.00, municipal: 0.00 },
  { ncm: "84716054", descricao: "Mouse (periférico de entrada para computador)",     nacional: 18.40, importados: 22.10, estadual: 12.00, municipal: 0.00 },
  { ncm: "84716052", descricao: "Teclado (periférico de entrada para computador)",  nacional: 18.20, importados: 22.00, estadual: 12.00, municipal: 0.00 },
  { ncm: "84715010", descricao: "Monitor de computador (LCD/LED)",                  nacional: 17.50, importados: 21.30, estadual: 12.00, municipal: 0.00 },
  { ncm: "84717090", descricao: "SSD / Pen Drive / HD Externo",                     nacional: 16.10, importados: 19.80, estadual: 12.00, municipal: 0.00 },

  // ── Smartphones e Acessórios ──────────────────────────────
  { ncm: "85171231", descricao: "Smartphones e telefones celulares",                nacional:  6.98, importados: 10.41, estadual: 12.00, municipal: 0.00 },
  { ncm: "85176294", descricao: "Smartwatches e pulseiras inteligentes",            nacional: 21.80, importados: 26.40, estadual: 12.00, municipal: 0.00 },

  // ── Televisores e Áudio ───────────────────────────────────
  { ncm: "85287200", descricao: "Televisores (LCD, LED, OLED, QLED)",               nacional: 15.38, importados: 18.01, estadual: 12.00, municipal: 0.00 },
  { ncm: "85198129", descricao: "Fones de ouvido e headphones",                     nacional: 24.17, importados: 28.46, estadual: 12.00, municipal: 0.00 },
  { ncm: "85182100", descricao: "Caixas de som e alto-falantes",                    nacional: 22.90, importados: 27.10, estadual: 12.00, municipal: 0.00 },

  // ── Impressoras e Câmeras ─────────────────────────────────
  { ncm: "84433190", descricao: "Impressoras jato de tinta / laser",                nacional: 18.45, importados: 22.10, estadual: 12.00, municipal: 0.00 },
  { ncm: "85258091", descricao: "Câmeras fotográficas digitais",                    nacional: 20.30, importados: 24.60, estadual: 12.00, municipal: 0.00 },
  { ncm: "85258010", descricao: "Câmeras de vídeo (filmadoras / action cam)",       nacional: 19.80, importados: 23.90, estadual: 12.00, municipal: 0.00 },

  // ── Games ─────────────────────────────────────────────────
  { ncm: "95045000", descricao: "Consoles de videogame",                            nacional: 25.40, importados: 31.20, estadual: 12.00, municipal: 0.00 },
  { ncm: "84433190", descricao: "Impressoras 3D",                                   nacional: 18.45, importados: 22.10, estadual: 12.00, municipal: 0.00 },

  // ── Outros Eletrônicos ────────────────────────────────────
  { ncm: "85044010", descricao: "Carregadores e fontes de alimentação",             nacional: 20.10, importados: 24.50, estadual: 12.00, municipal: 0.00 },
  { ncm: "85340000", descricao: "Roteadores Wi-Fi e equipamentos de rede",          nacional: 19.20, importados: 23.40, estadual: 12.00, municipal: 0.00 },

  // ── Alimentação ───────────────────────────────────────────
  { ncm: "02011000", descricao: "Carne bovina em carcaça ou meia carcaça",          nacional:  5.02, importados:  8.29, estadual:  7.00, municipal: 0.00 },
  { ncm: "22021000", descricao: "Refrigerantes (com adição de açúcar ou adoçante)", nacional: 22.15, importados: 26.05, estadual: 25.00, municipal: 0.00 },
  { ncm: "22030000", descricao: "Cerveja de malte",                                 nacional: 43.93, importados: 49.82, estadual: 25.00, municipal: 0.00 },
  { ncm: "22083020", descricao: "Uísque (whisky) e outras bebidas destiladas",      nacional: 61.88, importados: 68.12, estadual: 25.00, municipal: 0.00 },

];

// =============================================================
// Mapeamento palavras-chave → NCM
// =============================================================
const KEYWORD_NCM_MAP = [
  { keywords: ['notebook', 'laptop', 'ultrabook', 'macbook', 'chromebook'],            ncm: '84713012' },
  { keywords: ['desktop', 'pc gamer', 'computador', 'all-in-one', 'imac'],             ncm: '84714190' },
  { keywords: ['tablet', 'ipad', 'samsung tab', 'kindle fire'],                        ncm: '84713019' },
  { keywords: ['smartphone', 'celular', 'iphone', 'galaxy', 'xiaomi', 'moto g', 'redmi'], ncm: '85171231' },
  { keywords: ['smartwatch', 'apple watch', 'galaxy watch', 'pulseira inteligente'],   ncm: '85176294' },
  { keywords: ['televisão', 'televisor', 'smart tv', 'oled tv', 'qled', 'led tv'],    ncm: '85287200' },
  { keywords: ['fone de ouvido', 'headphone', 'earphone', 'airpods', 'headset'],       ncm: '85198129' },
  { keywords: ['caixa de som', 'speaker', 'alto-falante', 'soundbar'],                 ncm: '85182100' },
  { keywords: ['impressora', 'printer', 'multifuncional'],                             ncm: '84433190' },
  { keywords: ['câmera fotográfica', 'camera digital', 'mirrorless', 'dslr'],         ncm: '85258091' },
  { keywords: ['filmadora', 'gopro', 'action cam', 'câmera de ação'],                  ncm: '85258010' },
  { keywords: ['mouse', 'rato computador', 'mouse gamer', 'mouse sem fio'],            ncm: '84716054' },
  { keywords: ['teclado', 'keyboard', 'teclado mecânico', 'teclado gamer'],            ncm: '84716052' },
  { keywords: ['monitor', 'tela computador', 'display', 'monitor gamer'],              ncm: '84715010' },
  { keywords: ['ssd', 'hd externo', 'pen drive', 'pendrive', 'memória usb'],           ncm: '84717090' },
  { keywords: ['console', 'playstation', 'xbox', 'nintendo switch', 'ps5', 'ps4'],    ncm: '95045000' },
  { keywords: ['roteador', 'router', 'wi-fi', 'modem', 'access point'],               ncm: '85340000' },
  { keywords: ['carregador', 'fonte notebook', 'adaptador', 'power bank'],             ncm: '85044010' },
  { keywords: ['cerveja', 'long neck', 'heineken', 'brahma'],                          ncm: '22030000' },
  { keywords: ['whisky', 'uísque', 'vodka', 'destilado'],                             ncm: '22083020' },
  { keywords: ['refrigerante', 'coca-cola', 'pepsi', 'guaraná'],                       ncm: '22021000' },
];

// =============================================================
// Tabela CEST — Substituição Tributária (Convênio ICMS 142/2018)
// =============================================================
const CEST_TABLE = [
  { cest: "21.055.00", ncm: "84713012", segmento: "Eletroeletrônicos",             descricao: "Computadores portáteis (notebooks, laptops, ultrabooks)" },
  { cest: "21.055.00", ncm: "84714190", segmento: "Eletroeletrônicos",             descricao: "Computadores desktop e All-in-One" },
  { cest: "21.055.00", ncm: "84713019", segmento: "Eletroeletrônicos",             descricao: "Tablets e dispositivos portáteis similares" },
  { cest: "21.056.00", ncm: "84716054", segmento: "Eletroeletrônicos",             descricao: "Mouse (periférico de entrada para computador)" },
  { cest: "21.056.00", ncm: "84716052", segmento: "Eletroeletrônicos",             descricao: "Teclado (periférico de entrada para computador)" },
  { cest: "21.058.00", ncm: "84715010", segmento: "Eletroeletrônicos",             descricao: "Monitores de vídeo para computador" },
  { cest: "21.082.00", ncm: "85171231", segmento: "Eletroeletrônicos",             descricao: "Smartphones e aparelhos de telefonia celular" },
  { cest: "21.082.00", ncm: "85176294", segmento: "Eletroeletrônicos",             descricao: "Smartwatches e pulseiras fitness inteligentes" },
  { cest: "21.068.00", ncm: "85287200", segmento: "Eletroeletrônicos",             descricao: "Televisores (LCD, LED, OLED, QLED)" },
  { cest: "21.061.00", ncm: "85198129", segmento: "Eletroeletrônicos",             descricao: "Fones de ouvido e headphones" },
  { cest: "21.061.00", ncm: "85182100", segmento: "Eletroeletrônicos",             descricao: "Caixas de som e alto-falantes portáteis" },
  { cest: "21.057.00", ncm: "84433190", segmento: "Eletroeletrônicos",             descricao: "Impressoras de uso doméstico ou profissional" },
  { cest: "21.063.00", ncm: "85258091", segmento: "Eletroeletrônicos",             descricao: "Câmeras fotográficas digitais" },
  { cest: "21.063.00", ncm: "85258010", segmento: "Eletroeletrônicos",             descricao: "Câmeras de vídeo (filmadoras, action cameras)" },
  { cest: "03.008.00", ncm: "22021000", segmento: "Bebidas",                       descricao: "Refrigerantes e bebidas gaseificadas" },
  { cest: "03.002.00", ncm: "22030000", segmento: "Bebidas",                       descricao: "Cerveja de malte" },
  { cest: "03.005.00", ncm: "22083020", segmento: "Bebidas",                       descricao: "Bebidas alcoólicas destiladas" },
];
