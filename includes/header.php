<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/public/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= APP_URL ?>"><i class="fas fa-running me-2"></i>Valencia Sports</a>
    <div class="navbar-nav ms-auto">
      <a class="nav-link" href="<?= APP_URL ?>/catalogo">Catálogo</a>
      <a class="nav-link" href="<?= APP_URL ?>/carrito"><i class="fas fa-cart-shopping"></i> <span id="cart-count">0</span></a>
      <?php if (isset($_SESSION['usuario'])): ?>
        <?php if ($_SESSION['rol'] === 'admin'): ?>
          <a class="nav-link" href="<?= APP_URL ?>/admin">Admin</a>
        <?php endif; ?>
        <a class="nav-link" href="<?= APP_URL ?>/logout">Salir</a>
      <?php else: ?>
        <a class="nav-link" href="<?= APP_URL ?>/login">Ingresar</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container mt-4">