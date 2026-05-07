<?php require BASE_PATH . 'includes/header.php'; ?>
<div class="row">
  <div class="col-md-3">
    <div class="card p-3">
      <h5>Filtros</h5>
      <form method="GET">
        <label class="form-label">Categoría</label>
        <select name="categoria" class="form-select mb-2">
          <option value="">Todas</option>
          <?php foreach ($categorias as $cat): ?>
          <option value="<?= $cat['id'] ?>" <?= ($_GET['categoria'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
            <?= $cat['nombre'] ?>
          </option>
          <?php endforeach; ?>
        </select>
        <label class="form-label">Buscar</label>
        <input type="text" name="busqueda" class="form-control mb-2" value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>">
        <button class="btn btn-primary w-100">Filtrar</button>
      </form>
    </div>
  </div>
  <div class="col-md-9">
    <div class="row">
      <?php foreach ($productos as $p): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100">
          <div class="card-body">
            <h6><?= htmlspecialchars($p['nombre']) ?></h6>
            <p class="fw-bold text-primary">Bs. <?= number_format($p['precio'], 2) ?></p>
            <p class="text-muted small">Stock: <?= $p['stock'] ?></p>
            <a href="<?= APP_URL ?>/producto/<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">Ver</a>
            <button class="btn btn-sm btn-primary" onclick='addToCart(<?= json_encode($p) ?>)'>Agregar</button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require BASE_PATH . 'includes/footer.php'; ?>