<?php require BASE_PATH . 'includes/header.php'; ?>
<div class="d-flex justify-content-between mb-3">
  <h2>Gestión de Productos</h2>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProducto">
    <i class="fas fa-plus"></i> Nuevo Producto
  </button>
</div>

<table class="table table-striped">
  <thead><tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr></thead>
  <tbody>
    <?php foreach ($productos as $p): ?>
    <tr>
      <td><?= $p['id'] ?></td>
      <td><?= htmlspecialchars($p['nombre']) ?></td>
      <td>Bs. <?= number_format($p['precio'], 2) ?></td>
      <td><?= $p['stock'] ?></td>
      <td>
        <form method="POST" style="display:inline">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')"><i class="fas fa-trash"></i></button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<!-- Modal crear producto -->
<div class="modal fade" id="modalProducto" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Nuevo Producto</h5></div>
      <form method="POST">
        <div class="modal-body">
          <input type="hidden" name="action" value="create">
          <div class="mb-2"><input type="text" name="nombre" class="form-control" placeholder="Nombre" required></div>
          <div class="mb-2"><textarea name="descripcion" class="form-control" placeholder="Descripción"></textarea></div>
          <div class="mb-2"><input type="number" step="0.01" name="precio" class="form-control" placeholder="Precio" required></div>
          <div class="mb-2"><input type="number" name="stock" class="form-control" placeholder="Stock" required></div>
          <div class="mb-2">
            <select name="categoria_id" class="form-select">
              <?php foreach ($categorias as $cat): ?>
              <option value="<?= $cat['id'] ?>"><?= $cat['nombre'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-2">
            <select name="marca_id" class="form-select">
              <?php foreach ($marcas as $m): ?>
              <option value="<?= $m['id'] ?>"><?= $m['nombre'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require BASE_PATH . 'includes/footer.php'; ?>