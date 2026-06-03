// =============================================================
// NeoCore — images.js
// Injeta imagens locais (product-images.js) no catálogo
// =============================================================

document.addEventListener('DOMContentLoaded', () => {
  if (typeof CATALOGO === 'undefined' || typeof PRODUCT_IMAGES === 'undefined') return;

  CATALOGO.forEach(item => {
    const url = PRODUCT_IMAGES[item.nome];
    if (url) item.img = url;
  });

  const grid = document.getElementById('catalog-grid');
  if (grid && grid.children.length > 0) {
    const ativo = document.querySelector('.cat-pill.active');
    const cat   = ativo?.getAttribute('onclick')?.match(/'([^']+)'/)?.[1] ?? 'todos';
    renderizarCatalogo(cat);
  }
});
