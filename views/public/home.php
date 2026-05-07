<?php require BASE_PATH . 'includes/header.php'; ?>

<!-- HERO -->
<section class="hero">
  <div class="hero-content">
    <div class="hero-eyebrow">Nueva Colección 2025</div>
    <h1 class="hero-title">
      Equipa<br>Tu<br><span class="accent">Victoria</span>
    </h1>
    <p class="hero-desc">Ropa, calzado y equipamiento deportivo de las mejores marcas del mundo. Rendimiento y estilo para atletas que no se conforman con menos.</p>
    <div class="hero-actions">
      <a href="<?= APP_URL ?>/catalogo" class="btn-vs btn-vs-primary">
        <i class="fas fa-arrow-right"></i> Ver Colección
      </a>
      <a href="#destacados" class="btn-vs btn-vs-outline">Explorar Ahora</a>
    </div>
    <div class="hero-stats">
      <div>
        <div class="hero-stat-num">2.4K+</div>
        <div class="hero-stat-label">Clientes</div>
      </div>
      <div>
        <div class="hero-stat-num">500+</div>
        <div class="hero-stat-label">Productos</div>
      </div>
      <div>
        <div class="hero-stat-num">4.9</div>
        <div class="hero-stat-label">Valoración</div>
      </div>
    </div>
  </div>
  <div class="hero-visual">
    <div class="hero-product-card">
      <div class="tag">Edición Limitada</div>
      <h3>Pro Runner<br>Elite X3</h3>
      <div class="precio">Bs. 890</div>
    </div>
  </div>
</section>

<!-- PRODUCTOS DESTACADOS -->
<section class="seccion" id="destacados" style="padding: 5rem 2rem;">
  <div class="seccion-header">
    <h2 class="seccion-title">Lo Mejor<br><span style="color:var(--naranja)">De La Temporada</span></h2>
    <a href="<?= APP_URL ?>/catalogo" class="btn-vs btn-vs-ghost">
      Ver todo el catálogo <i class="fas fa-arrow-right ms-2"></i>
    </a>
  </div>

  <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap:1.5rem;">
    <?php foreach ($productos as $p): ?>
    <div class="producto-card">
      <div class="producto-card-img">
        <span class="categoria-tag"><?= htmlspecialchars($p['categorias']['nombre'] ?? 'Sport') ?></span>
        <i class="fas fa-running icono-producto"></i>
      </div>
      <div class="producto-card-body">
        <div class="producto-marca"><?= htmlspecialchars($p['marcas']['nombre'] ?? '') ?></div>
        <div class="producto-nombre"><?= htmlspecialchars($p['nombre']) ?></div>
        <div class="producto-footer">
          <div class="producto-precio">Bs. <?= number_format($p['precio'], 2) ?></div>
          <button class="btn-agregar" onclick='addToCart(<?= json_encode($p) ?>)' title="Agregar al carrito">
            <i class="fas fa-plus"></i>
          </button>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require BASE_PATH . 'includes/footer.php'; ?>