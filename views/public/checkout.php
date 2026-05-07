<?php require BASE_PATH . 'includes/header.php'; ?>
<h2>Checkout</h2>
<div class="row">
  <div class="col-md-8">
    <form method="POST" action="<?= APP_URL ?>/checkout">
      <input type="hidden" name="carrito" id="carrito-data">
      <div class="mb-3"><label class="form-label">Nombre completo</label>
        <input type="text" name="nombre" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Dirección de envío</label>
        <textarea name="direccion" class="form-control" rows="3" required></textarea></div>
      <div class="mb-3"><label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control" required></div>
      <button type="submit" class="btn btn-success btn-lg w-100" onclick="prepareCheckout()">
        <i class="fas fa-check-circle"></i> Confirmar Pedido
      </button>
    </form>
  </div>
</div>
<script>
function prepareCheckout() {
  document.getElementById('carrito-data').value = localStorage.getItem('carrito') || '[]';
}
</script>
<?php require BASE_PATH . 'includes/footer.php'; ?>