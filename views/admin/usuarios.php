<?php require BASE_PATH . 'includes/header.php'; ?>
<h2>Gestión de Usuarios</h2>
<table class="table table-striped">
  <thead><tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Registro</th></tr></thead>
  <tbody>
    <?php foreach ($usuarios as $u): ?>
    <tr>
      <td><?= htmlspecialchars($u['nombre']) ?></td>
      <td><?= htmlspecialchars($u['email']) ?></td>
      <td><span class="badge bg-<?= $u['rol'] === 'admin' ? 'danger' : 'secondary' ?>"><?= $u['rol'] ?></span></td>
      <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require BASE_PATH . 'includes/footer.php'; ?>