<?php require BASE_PATH . 'includes/header.php'; ?>

<div style="padding:2.5rem 2rem;">

  <!-- Breadcrumb -->
  <div style="font-size:0.7rem;letter-spacing:2px;text-transform:uppercase;color:var(--gris-claro);margin-bottom:2rem;">
    <a href="<?= APP_URL ?>" style="color:var(--gris-claro);text-decoration:none;">Inicio</a>
    <span style="margin:0 0.5rem;color:var(--naranja);">›</span>
    <a href="<?= APP_URL ?>/catalogo" style="color:var(--gris-claro);text-decoration:none;">Catálogo</a>
    <span style="margin:0 0.5rem;color:var(--naranja);">›</span>
    <span style="color:var(--blanco);">Mi Carrito</span>
  </div>

  <div style="display:grid;grid-template-columns:1fr 360px;gap:2rem;align-items:start;">

    <!-- LISTA DE ITEMS -->
    <div>
      <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:1.5rem;">
        <h1 style="font-size:2.5rem;font-weight:900;text-transform:uppercase;">
          Mi <span style="color:var(--naranja)">Carrito</span>
        </h1>
        <span style="font-size:0.75rem;letter-spacing:2px;text-transform:uppercase;color:var(--gris-claro);" id="items-count">0 artículos</span>
      </div>

      <!-- Items -->
      <div id="carrito-items">
        <!-- Se renderiza con JS -->
      </div>

      <!-- Carrito vacío -->
      <div id="carrito-vacio" style="display:none;text-align:center;padding:5rem 2rem;">
        <i class="fas fa-cart-shopping" style="font-size:3.5rem;color:var(--negro-4);margin-bottom:1.5rem;"></i>
        <h3 style="font-family:'Barlow Condensed',sans-serif;font-size:1.5rem;text-transform:uppercase;margin-bottom:0.5rem;">Carrito Vacío</h3>
        <p style="color:var(--gris-claro);margin-bottom:2rem;">Todavía no agregaste ningún producto.</p>
        <a href="<?= APP_URL ?>/catalogo" class="btn-vs btn-vs-primary">
          <i class="fas fa-arrow-right"></i> Explorar Catálogo
        </a>
      </div>

      <!-- Seguir comprando -->
      <div style="margin-top:1.5rem;">
        <a href="<?= APP_URL ?>/catalogo" class="btn-vs btn-vs-ghost" style="font-size:0.8rem;">
          <i class="fas fa-arrow-left"></i> Seguir Comprando
        </a>
      </div>
    </div>

    <!-- RESUMEN -->
    <div class="carrito-resumen" id="resumen-box" style="display:none;">
      <div style="font-size:0.7rem;letter-spacing:3px;text-transform:uppercase;color:var(--naranja);margin-bottom:1.25rem;">
        Tu Pedido
      </div>

      <div id="resumen-items" style="margin-bottom:1rem;font-size:0.85rem;color:var(--gris-claro);"></div>

      <div class="resumen-row">
        <span>Subtotal</span>
        <span id="resumen-subtotal">Bs. 0.00</span>
      </div>
      <div class="resumen-row">
        <span>Envío</span>
        <span style="color:var(--naranja);">A calcular</span>
      </div>
      <div class="resumen-total">
        <span>Total</span>
        <span class="precio" id="resumen-total">Bs. 0.00</span>
      </div>

      <a href="<?= APP_URL ?>/checkout" class="btn-vs btn-vs-primary" id="btn-checkout"
        style="width:100%;justify-content:center;margin-top:1.5rem;font-size:0.85rem;">
        Confirmar Pedido <i class="fas fa-arrow-right"></i>
      </a>

      <div style="margin-top:1.25rem;display:flex;flex-direction:column;gap:0.5rem;">
        <div style="display:flex;align-items:center;gap:0.6rem;font-size:0.75rem;color:var(--gris-claro);">
          <i class="fas fa-truck" style="color:var(--naranja);width:16px;"></i>
          Envío a todo Bolivia
        </div>
        <div style="display:flex;align-items:center;gap:0.6rem;font-size:0.75rem;color:var(--gris-claro);">
          <i class="fas fa-shield-halved" style="color:var(--naranja);width:16px;"></i>
          Compra 100% segura
        </div>
        <div style="display:flex;align-items:center;gap:0.6rem;font-size:0.75rem;color:var(--gris-claro);">
          <i class="fas fa-rotate-left" style="color:var(--naranja);width:16px;"></i>
          30 días para devolver
        </div>
      </div>
    </div>

  </div>
</div>

<script>
function renderCarrito() {
  const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
  const container = document.getElementById('carrito-items');
  const vacio = document.getElementById('carrito-vacio');
  const resumen = document.getElementById('resumen-box');
  const countEl = document.getElementById('items-count');

  const totalItems = carrito.reduce((a, i) => a + i.cantidad, 0);
  countEl.textContent = totalItems + ' artículo' + (totalItems !== 1 ? 's' : '');

  if (!carrito.length) {
    container.innerHTML = '';
    vacio.style.display = 'block';
    resumen.style.display = 'none';
    return;
  }

  vacio.style.display = 'none';
  resumen.style.display = 'block';

  let total = 0;
  let resumenItems = '';

  container.innerHTML = carrito.map((item, i) => {
    const sub = item.precio * item.cantidad;
    total += sub;
    resumenItems += `<div style="display:flex;justify-content:space-between;margin-bottom:0.4rem;">
      <span>${item.nombre} x${item.cantidad}</span>
      <span>Bs. ${sub.toFixed(2)}</span>
    </div>`;
    return `
    <div class="carrito-item">
      <div class="carrito-item-img">
        <i class="fas fa-running"></i>
      </div>
      <div class="carrito-item-info">
        <div class="carrito-item-nombre">${item.nombre}</div>
        <div class="carrito-item-precio">Bs. ${parseFloat(item.precio).toFixed(2)} / ud.</div>
      </div>
      <div class="qty-control">
        <button class="qty-btn" onclick="changeQty(${i}, -1)">−</button>
        <div class="qty-num">${item.cantidad}</div>
        <button class="qty-btn" onclick="changeQty(${i}, 1)">+</button>
      </div>
      <div style="font-family:'Barlow Condensed',sans-serif;font-size:1.1rem;font-weight:700;min-width:90px;text-align:right;">
        Bs. ${sub.toFixed(2)}
      </div>
      <button onclick="removeItem(${i})"
        style="background:none;border:none;color:var(--gris-medio);cursor:pointer;font-size:1rem;padding:0.25rem;transition:var(--transicion);"
        onmouseover="this.style.color='var(--naranja)'"
        onmouseout="this.style.color='var(--gris-medio)'">
        <i class="fas fa-trash"></i>
      </button>
    </div>`;
  }).join('');

  document.getElementById('resumen-items').innerHTML = resumenItems;
  document.getElementById('resumen-subtotal').textContent = 'Bs. ' + total.toFixed(2);
  document.getElementById('resumen-total').textContent = 'Bs. ' + total.toFixed(2);
}

function changeQty(i, delta) {
  let c = JSON.parse(localStorage.getItem('carrito') || '[]');
  c[i].cantidad = Math.max(1, c[i].cantidad + delta);
  localStorage.setItem('carrito', JSON.stringify(c));
  renderCarrito();
  updateCartCount();
}

function removeItem(i) {
  let c = JSON.parse(localStorage.getItem('carrito') || '[]');
  c.splice(i, 1);
  localStorage.setItem('carrito', JSON.stringify(c));
  renderCarrito();
  updateCartCount();
}

function updateCartCount() {
  const c = JSON.parse(localStorage.getItem('carrito') || '[]');
  const el = document.getElementById('cart-count');
  if (el) el.textContent = c.reduce((a, i) => a + i.cantidad, 0);
}

renderCarrito();
</script>

<?php require BASE_PATH . 'includes/footer.php'; ?>