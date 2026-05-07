<?php require BASE_PATH . 'includes/header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow">
      <div class="card-body p-4">
        <h3 class="text-center mb-4">Crear Cuenta</h3>
        <form method="POST">
          <div class="mb-3"><label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required></div>
          <button class="btn btn-primary w-100">Registrarse</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require BASE_PATH . 'includes/footer.php'; ?>