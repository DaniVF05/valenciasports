<?php
// ── PROTECCIÓN: si no está logueado, redirigir al login ──
if (!isset($_SESSION['usuario'])) {
    // Guardar URL de retorno para volver al checkout después del login
    $_SESSION['redirect_after_login'] = APP_URL . '/checkout';
    header('Location: ' . APP_URL . '/login?msg=login_required');
    exit;
}
?>
<?php require BASE_PATH . 'includes/header.php'; ?>

<div style="padding:2.5rem 2rem;">

  <!-- Mensaje de éxito -->
  <?php if (isset($_GET['success'])): ?>
  <div class="vs-alert vs-alert-success" style="max-width:700px; margin:0 auto 2rem;">
    <i class="fas fa-check-circle"></i> ¡Pedido confirmado exitosamente! Nos pondremos en contacto contigo pronto.
    <a href="<?= APP_URL ?>" style="color:inherit; margin-left:1rem; text-decoration:underline;">Volver al inicio</a>
  </div>
  <?php endif; ?>

  <!-- Steps -->
  <div style="display:flex; align-items:center; gap:0; margin-bottom:3rem; max-width:600px;">
    <?php
    $steps = [
      ['num'=>1,'label'=>'Carrito','icon'=>'fa-cart-shopping'],
      ['num'=>2,'label'=>'Datos','icon'=>'fa-user'],
      ['num'=>3,'label'=>'Pago','icon'=>'fa-credit-card'],
      ['num'=>4,'label'=>'Confirmación','icon'=>'fa-check'],
    ];
    foreach ($steps as $s):
      $active = $s['num'] === 2;
      $done   = $s['num'] === 1;
    ?>
    <div style="display:flex; align-items:center; flex:1;">
      <div style="display:flex; flex-direction:column; align-items:center; gap:0.4rem;">
        <div style="width:36px;height:36px;border-radius:50%;background:<?= $done?'var(--naranja)':($active?'var(--naranja)':'var(--negro-4)') ?>;display:flex;align-items:center;justify-content:center;font-size:0.85rem;">
          <?php if ($done): ?>
            <i class="fas fa-check" style="color:var(--blanco);"></i>
          <?php else: ?>
            <i class="fas <?= $s['icon'] ?>" style="color:<?= $active?'var(--blanco)':'var(--gris-medio)' ?>;font-size:0.8rem;"></i>
          <?php endif; ?>
        </div>
        <span style="font-size:0.6rem;letter-spacing:1px;text-transform:uppercase;color:<?= $active?'var(--blanco)':'var(--gris-medio)' ?>;"><?= $s['label'] ?></span>
      </div>
      <?php if ($s['num'] < count($steps)): ?>
      <div style="flex:1;height:1px;background:<?= $done?'var(--naranja)':'var(--negro-4)' ?>;margin:0 0.5rem;margin-bottom:1.2rem;"></div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>

  <div style="display:grid; grid-template-columns:1fr 360px; gap:2rem; align-items:start;">

    <!-- FORMULARIO -->
    <form method="POST" action="<?= APP_URL ?>/checkout" id="checkout-form">
      <input type="hidden" name="carrito" id="carrito-data">

      <!-- Info de contacto -->
      <div class="vs-card" style="margin-bottom:1.5rem;">
        <div class="vs-card-header">
          <div class="vs-card-title"><span style="color:var(--naranja);margin-right:0.5rem;">①</span> Información de Contacto</div>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <div class="vs-form-group">
            <label class="vs-label">Nombre</label>
            <input type="text" name="nombre" class="vs-input"
              value="<?= htmlspecialchars($_SESSION['usuario']['nombre'] ?? '') ?>"
              placeholder="Tu nombre" required>
          </div>
          <div class="vs-form-group">
            <label class="vs-label">Apellido</label>
            <input type="text" name="apellido" class="vs-input" placeholder="Tu apellido">
          </div>
          <div class="vs-form-group">
            <label class="vs-label">Correo Electrónico</label>
            <input type="email" name="email" class="vs-input"
              value="<?= htmlspecialchars($_SESSION['usuario']['email'] ?? '') ?>"
              placeholder="correo@ejemplo.com" required>
          </div>
          <div class="vs-form-group">
            <label class="vs-label">Teléfono / WhatsApp</label>
            <input type="text" name="telefono" class="vs-input" placeholder="+591 7XXXXXXX" required>
          </div>
        </div>
      </div>

      <!-- Dirección -->
      <div class="vs-card" style="margin-bottom:1.5rem;">
        <div class="vs-card-header">
          <div class="vs-card-title"><span style="color:var(--naranja);margin-right:0.5rem;">②</span> Dirección de Envío</div>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <div class="vs-form-group">
            <label class="vs-label">Ciudad</label>
            <select name="ciudad" class="vs-select" required>
              <option value="">Selecciona tu ciudad</option>
              <option>Cochabamba</option>
              <option>La Paz</option>
              <option>Santa Cruz</option>
              <option>Oruro</option>
              <option>Potosí</option>
              <option>Sucre</option>
              <option>Tarija</option>
            </select>
          </div>
          <div class="vs-form-group">
            <label class="vs-label">Zona / Barrio</label>
            <input type="text" name="zona" class="vs-input" placeholder="Ej: El Temporal" required>
          </div>
          <div class="vs-form-group" style="grid-column:1/-1;">
            <label class="vs-label">Dirección Completa</label>
            <input type="text" name="direccion" class="vs-input" placeholder="Calle, número, referencias" required>
          </div>
          <div class="vs-form-group" style="grid-column:1/-1;">
            <label class="vs-label">Notas <span style="color:var(--gris-medio);font-size:0.65rem;">(opcional)</span></label>
            <textarea name="notas" class="vs-textarea" rows="2" placeholder="Indicaciones para el repartidor..." style="resize:vertical;"></textarea>
          </div>
        </div>
      </div>

      <!-- Método de pago -->
      <div class="vs-card" style="margin-bottom:1.5rem;">
        <div class="vs-card-header">
          <div class="vs-card-title"><span style="color:var(--naranja);margin-right:0.5rem;">③</span> Método de Pago</div>
        </div>
        <?php
        $metodos = [
          ['val'=>'qr',       'label'=>'QR Bolivia',            'sub'=>'Pago rápido con cualquier banco boliviano', 'icon'=>'fa-qrcode',          'tag'=>'RECOMENDADO'],
          ['val'=>'transfer', 'label'=>'Transferencia Bancaria', 'sub'=>'BNB, BCP, Banco Unión, FIE',               'icon'=>'fa-building-columns', 'tag'=>null],
          ['val'=>'tarjeta',  'label'=>'Tarjeta Crédito/Débito', 'sub'=>'Visa, Mastercard',                         'icon'=>'fa-credit-card',      'tag'=>null],
          ['val'=>'contra',   'label'=>'Pago Contra Entrega',    'sub'=>'Solo Cochabamba (efectivo)',                'icon'=>'fa-money-bill',       'tag'=>null],
        ];
        foreach ($metodos as $m):
        ?>
        <label style="display:flex;align-items:center;gap:1rem;padding:1rem;border:1px solid var(--negro-4);border-radius:var(--radio);cursor:pointer;margin-bottom:0.75rem;transition:var(--transicion);"
          onmouseover="this.style.borderColor='var(--naranja)'"
          onmouseout="if(!this.querySelector('input').checked)this.style.borderColor='var(--negro-4)'"
          onclick="document.querySelectorAll('.pago-label').forEach(l=>l.style.borderColor='var(--negro-4)');this.style.borderColor='var(--naranja)'"
          class="pago-label">
          <input type="radio" name="metodo_pago" value="<?= $m['val'] ?>"
            style="accent-color:var(--naranja);" <?= $m['val']==='qr'?'checked':'' ?>>
          <i class="fas <?= $m['icon'] ?>" style="color:var(--naranja);width:20px;font-size:1rem;"></i>
          <div style="flex:1;">
            <div style="font-weight:600;font-size:0.9rem;"><?= $m['label'] ?></div>
            <div style="font-size:0.75rem;color:var(--gris-claro);"><?= $m['sub'] ?></div>
          </div>
          <?php if ($m['tag']): ?>
          <span style="font-size:0.6rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;background:rgba(255,77,0,0.15);color:var(--naranja);padding:0.2rem 0.5rem;border-radius:2px;"><?= $m['tag'] ?></span>
          <?php endif; ?>
        </label>
        <?php endforeach; ?>
      </div>

      <button type="submit" id="btn-confirmar" class="btn-vs btn-vs-primary"
        style="width:100%; justify-content:center; font-size:1rem; padding:1rem;"
        onclick="return prepareAndSubmit()">
        <i class="fas fa-check-circle"></i> Confirmar Pedido
      </button>
    </form>

    <!-- RESUMEN -->
    <div class="carrito-resumen">
      <div style="font-size:0.7rem;letter-spacing:3px;text-transform:uppercase;color:var(--naranja);margin-bottom:1.25rem;">Tu Pedido</div>
      <div id="resumen-items" style="font-size:0.85rem;color:var(--gris-claro);margin-bottom:1rem;">Cargando...</div>
      <div class="resumen-row"><span>Subtotal</span><span id="r-sub">Bs. 0.00</span></div>
      <div class="resumen-row"><span>Envío</span><span style="color:var(--naranja);">A calcular</span></div>
      <div class="resumen-total">
        <span>Total</span>
        <span class="precio" id="r-total">Bs. 0.00</span>
      </div>
      <div style="margin-top:1.25rem; display:flex; flex-direction:column; gap:0.5rem;">
        <div style="display:flex;align-items:center;gap:0.6rem;font-size:0.75rem;color:var(--gris-claro);">
          <i class="fas fa-truck" style="color:var(--naranja);width:16px;"></i> Envío a todo Bolivia
        </div>
        <div style="display:flex;align-items:center;gap:0.6rem;font-size:0.75rem;color:var(--gris-claro);">
          <i class="fas fa-shield-halved" style="color:var(--naranja);width:16px;"></i> Compra 100% segura
        </div>
        <div style="display:flex;align-items:center;gap:0.6rem;font-size:0.75rem;color:var(--gris-claro);">
          <i class="fas fa-rotate-left" style="color:var(--naranja);width:16px;"></i> 30 días para devolver
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Cargar resumen desde localStorage
(function() {
  const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
  if (!carrito.length) {
    document.getElementById('resumen-items').innerHTML = '<div style="text-align:center;color:var(--gris-medio);padding:1rem;">Carrito vacío</div>';
    return;
  }
  let total = 0, html = '';
  carrito.forEach(item => {
    const sub = item.precio * item.cantidad;
    total += sub;
    html += `<div style="display:flex;justify-content:space-between;padding:0.35rem 0;border-bottom:1px solid var(--negro-4);">
      <span>${item.nombre} <span style="color:var(--naranja);">x${item.cantidad}</span></span>
      <span>Bs. ${sub.toFixed(2)}</span>
    </div>`;
  });
  document.getElementById('resumen-items').innerHTML = html;
  document.getElementById('r-sub').textContent = 'Bs. ' + total.toFixed(2);
  document.getElementById('r-total').textContent = 'Bs. ' + total.toFixed(2);
})();

// Al confirmar: meter carrito en el form y limpiar localStorage
function prepareAndSubmit() {
  const carrito = localStorage.getItem('carrito') || '[]';
  const parsed  = JSON.parse(carrito);

  if (!parsed.length) {
    alert('Tu carrito está vacío. Agrega productos antes de confirmar.');
    return false;
  }

  document.getElementById('carrito-data').value = carrito;

  // Limpiar carrito DESPUÉS de que el form se envíe
  // Lo hacemos antes y confiamos en la redirección del servidor
  localStorage.removeItem('carrito');

  // Actualizar badge
  const el = document.getElementById('cart-count');
  if (el) el.textContent = '0';

  return true; // permitir envío del form
}
</script>

<?php require BASE_PATH . 'includes/footer.php'; ?>