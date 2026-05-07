<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="<?= APP_URL ?>/public/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar">
  <div class="container">
    <a class="navbar-brand" href="<?= APP_URL ?>">
      Valencia<span>Sports</span>
    </a>
    <div style="display:flex; align-items:center; gap:0.5rem; margin-left:auto;">
      <a class="nav-link" href="<?= APP_URL ?>/catalogo">Catálogo</a>
      <a class="nav-link" href="#">Marcas</a>
      <a class="nav-link" href="#">Nosotros</a>
      <a class="nav-link" href="<?= APP_URL ?>/carrito" style="position:relative;">
        <i class="fas fa-cart-shopping"></i>
        <span class="cart-badge" id="cart-count">0</span>
      </a>
      <?php if (isset($_SESSION['usuario'])): ?>
        <?php if ($_SESSION['rol'] === 'admin'): ?>
          <a class="nav-link" href="<?= APP_URL ?>/admin"><i class="fas fa-gauge"></i></a>
        <?php endif; ?>
        <a href="<?= APP_URL ?>/logout" class="btn-vs btn-vs-outline" style="padding:0.4rem 1rem; font-size:0.75rem;">Salir</a>
      <?php else: ?>
        <a href="<?= APP_URL ?>/login" class="btn-vs btn-vs-primary btn-nav-ingresa">Ingresar</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div id="main-content">