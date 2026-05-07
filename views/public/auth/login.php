<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ingresar — <?= APP_NAME ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="<?= APP_URL ?>/public/css/style.css" rel="stylesheet">
</head>
<body>

<div class="auth-layout">
  <div class="auth-left">
    <a href="<?= APP_URL ?>" style="text-decoration:none; margin-bottom:3rem; display:block;">
      <span style="font-family:'Barlow Condensed',sans-serif; font-weight:900; font-size:1.4rem; letter-spacing:2px; text-transform:uppercase; color:var(--blanco);">
        Valencia<span style="color:var(--naranja)">Sports</span>
      </span>
    </a>
    <h1 class="auth-left-title">Tu Cuenta,<br>Tu <span class="accent">Ventaja</span></h1>
    <p style="color:var(--gris-claro); margin-top:1.5rem; max-width:340px; line-height:1.7;">
      Accede a ofertas exclusivas, seguimiento de pedidos en tiempo real y un historial completo de tus compras.
    </p>
    <div style="display:flex; gap:2.5rem; margin-top:3rem; padding-top:2rem; border-top:1px solid var(--negro-4);">
      <div>
        <div style="font-family:'Barlow Condensed',sans-serif; font-size:1.8rem; font-weight:900;">2.4K+</div>
        <div style="font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; color:var(--gris-claro);">Clientes</div>
      </div>
      <div>
        <div style="font-family:'Barlow Condensed',sans-serif; font-size:1.8rem; font-weight:900;">500+</div>
        <div style="font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; color:var(--gris-claro);">Productos</div>
      </div>
      <div>
        <div style="font-family:'Barlow Condensed',sans-serif; font-size:1.8rem; font-weight:900;">4.9</div>
        <div style="font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; color:var(--gris-claro);">Valoración</div>
      </div>
    </div>
  </div>

  <div class="auth-right">
    <div style="max-width:400px; width:100%; margin:0 auto;">
      <div class="auth-tabs">
        <a href="<?= APP_URL ?>/login" class="auth-tab active">Ingresar</a>
        <a href="<?= APP_URL ?>/registro" class="auth-tab">Registrarse</a>
      </div>

      <h2 style="font-size:2.2rem; margin-bottom:0.5rem;">Bienvenido <span style="color:var(--naranja)">De Vuelta</span></h2>
      <p style="color:var(--gris-claro); font-size:0.9rem; margin-bottom:2rem;">Ingresa tu cuenta y contraseña</p>

      <!-- Aviso si viene del checkout -->
      <?php if (isset($_GET['msg']) && $_GET['msg'] === 'login_required'): ?>
      <div class="vs-alert vs-alert-info" style="margin-bottom:1.25rem;">
        <i class="fas fa-lock"></i> Debes iniciar sesión para completar tu compra.
      </div>
      <?php endif; ?>

      <?php if (isset($error)): ?>
        <div class="vs-alert vs-alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="vs-form-group">
          <label class="vs-label">Correo Electrónico</label>
          <input type="email" name="email" class="vs-input" placeholder="tu@correo.com" required>
        </div>
        <div class="vs-form-group">
          <label class="vs-label">Contraseña</label>
          <input type="password" name="password" class="vs-input" placeholder="Tu contraseña" required>
        </div>
        <button type="submit" class="btn-vs btn-vs-primary" style="width:100%; justify-content:center; margin-top:0.5rem;">
          Ingresar a Mi Cuenta
        </button>
      </form>

      <div style="text-align:center; margin-top:1.5rem; color:var(--gris-claro); font-size:0.85rem;">
        ¿No tienes cuenta? <a href="<?= APP_URL ?>/registro" style="color:var(--naranja); text-decoration:none;">Regístrate gratis</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>