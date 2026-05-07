<?php require BASE_PATH . 'includes/header.php'; ?>
<?php if ($producto): ?>
<div class="row">
  <div class="col-md-6">
    <div class="bg-light rounded p-5 text-center">
      <i class="fas fa-running fa-8x text-primary"></i>
    </div>
  </div>
  <div class="col-md-6">
    <h2><?= htmlspecialchars($producto['nombre']) ?></h2>
    <p class="text-muted"><?= $producto['categorias']['nombre'] ?? '' ?> | <?= $producto['marcas']['nombre'] ?? '' ?></p>
    <p><?= htmlspecialchars($producto['descripcion']) ?></p>
    <h3 class="text-primary">Bs. <?= number_format($producto['precio'], 2) ?></h3>
    <p>Stock disponible: <strong><?= $producto['stock'] ?></strong></p>
    <button class="btn btn-primary btn-lg" onclick='addToCart(<?= json_encode($producto) ?>); window.location="<?= APP_URL ?>/carrito"'>
      <i class="fas fa-cart-plus"></i> Agregar al Carrito
    </button>
  </div>
</div>
<?php endif; ?>
<?php require BASE_PATH . 'includes/footer.php'; ?>