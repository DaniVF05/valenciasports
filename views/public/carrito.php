<?php require BASE_PATH . 'includes/header.php'; ?>
<h2>Carrito de Compras</h2>
<div id="carrito-container">
  <table class="table" id="tabla-carrito">
    <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th><th></th></tr></thead>
    <tbody id="carrito-body"></tbody>
    <tfoot><tr><th colspan="3">Total</th><th id="total-carrito">Bs. 0.00</th><th></th></tr></tfoot>
  </table>
  <a href="<?= APP_URL ?>/checkout" class="btn btn-success btn-lg">Proceder al Checkout</a>
</div>
<script>
function renderCarrito() {
  const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
  const tbody = document.getElementById('carrito-body');
  let total = 0;
  tbody.innerHTML = carrito.map((item, i) => {
    const sub = item.precio * item.cantidad;
    total += sub;
    return `<tr>
      <td>${item.nombre}</td>
      <td><input type="number" value="${item.cantidad}" min="1" class="form-control form-control-sm" style="width:70px" onchange="updateQty(${i}, this.value)"></td>
      <td>Bs. ${parseFloat(item.precio).toFixed(2)}</td>
      <td>Bs. ${sub.toFixed(2)}</td>
      <td><button class="btn btn-sm btn-danger" onclick="removeItem(${i})"><i class="fas fa-trash"></i></button></td>
    </tr>`;
  }).join('');
  document.getElementById('total-carrito').textContent = 'Bs. ' + total.toFixed(2);
}
function updateQty(i, qty) {
  let c = JSON.parse(localStorage.getItem('carrito') || '[]');
  c[i].cantidad = parseInt(qty); localStorage.setItem('carrito', JSON.stringify(c)); renderCarrito();
}
function removeItem(i) {
  let c = JSON.parse(localStorage.getItem('carrito') || '[]');
  c.splice(i, 1); localStorage.setItem('carrito', JSON.stringify(c)); renderCarrito();
}
renderCarrito();
</script>
<?php require BASE_PATH . 'includes/footer.php'; ?>