<?php require BASE_PATH . 'includes/header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-4">
    <div class="card shadow">
      <div class="card-body p-4">
        <h3 class="text-center mb-4"><i class="fas fa-running text-primary"></i> Valencia Sports</h3>
        <?php if (isset($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <form method="POST">
          <div class="mb-3"><label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required></div>
          <button class="btn btn-primary w-100">Ingresar</button>
        </form>
        <p class="text-center mt-3">¿No tienes cuenta? <a href="<?= APP_URL ?>/registro">Regístrate</a></p>
      </div>
    </div>
  </div>
</div>
<?php require BASE_PATH . 'includes/footer.php'; ?>