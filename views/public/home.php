<?php require BASE_PATH . 'includes/header.php'; ?>

<div class="jumbotron bg-primary text-white rounded p-5 mb-4">
  <h1 class="display-4">Bienvenido a Valencia Sports</h1>
  <p class="lead">Tu tienda de artículos deportivos #1 en Bolivia</p>
  <a href="<?= APP_URL ?>/catalogo" class="btn btn-light btn-lg">Ver Catálogo</a>
</div>

<h2 class="mb-4">Productos Destacados</h2>
<div class="row">
  <?php foreach ($productos as $p): ?>
  <div class="col-md-4 mb-4">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($p['nombre']) ?></h5>
        <p class="text-muted"><?= $p['categorias']['nombre'] ?? '' ?></p>
        <p class="fw-bold text-primary fs-5">Bs. <?= number_format($p['precio'], 2) ?></p>
        <a href="<?= APP_URL ?>/producto/<?= $p['id'] ?>" class="btn btn-primary w-100">Ver Detalle</a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php require BASE_PATH . 'includes/footer.php'; ?>