<?php require BASE_PATH . 'includes/header.php'; ?>
<h2>Gestión de Pedidos</h2>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Total</th><th>Estado</th><th>Fecha</th><th>Acción</th></tr></thead>
  <tbody>
    <?php foreach ($pedidos as $p): ?>
    <tr>
      <td>#<?= $p['id'] ?></td>
      <td>Bs. <?= number_format($p['total'], 2) ?></td>
      <td><span class="badge bg-<?= match($p['estado']) {
        'entregado'=>'success','enviado'=>'info','procesando'=>'primary','cancelado'=>'danger',default=>'warning'
      } ?>"><?= $p['estado'] ?></span></td>
      <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
      <td>
        <form method="POST" class="d-flex gap-2">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <select name="estado" class="form-select form-select-sm">
            <?php foreach (['pendiente','procesando','enviado','entregado','cancelado'] as $e): ?>
            <option value="<?= $e ?>" <?= $p['estado'] === $e ? 'selected' : '' ?>><?= $e ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-sm btn-primary">OK</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require BASE_PATH . 'includes/footer.php'; ?>