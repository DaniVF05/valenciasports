<?php require BASE_PATH . 'includes/header.php'; ?>

<div style="display:grid; grid-template-columns:240px 1fr; gap:2rem; padding:2.5rem 2rem; min-height:80vh;">

  <!-- PANEL DE FILTROS -->
  <aside class="filtros-panel" style="align-self:start;">
    <div class="filtros-title"><i class="fas fa-sliders me-2" style="color:var(--naranja)"></i>Filtros</div>

    <form method="GET" id="filtros-form">

      <!-- Búsqueda -->
      <div class="filtro-grupo">
        <div style="position:relative;">
          <input type="text" name="busqueda" class="vs-input" placeholder="Buscar productos..."
            value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>"
            style="padding-right:2.5rem;"
            oninput="document.getElementById('filtros-form').submit()">
          <i class="fas fa-search" style="position:absolute;right:0.9rem;top:50%;transform:translateY(-50%);color:var(--gris-medio);pointer-events:none;"></i>
        </div>
      </div>

      <hr class="vs-divider" style="margin:1rem 0;">

      <!-- Categorías -->
      <div class="filtro-grupo">
        <span class="filtro-grupo-label">Categoría</span>
        <?php foreach ($categorias as $cat): ?>
        <label style="display:flex;align-items:center;gap:0.6rem;padding:0.4rem 0;cursor:pointer;">
          <input type="radio" name="categoria" value="<?= $cat['id'] ?>"
            <?= ($_GET['categoria'] ?? '') == $cat['id'] ? 'checked' : '' ?>
            style="accent-color:var(--naranja);"
            onchange="this.form.submit()">
          <span style="font-size:0.85rem;color:var(--blanco-80);"><?= htmlspecialchars($cat['nombre']) ?></span>
        </label>
        <?php endforeach; ?>
        <label style="display:flex;align-items:center;gap:0.6rem;padding:0.4rem 0;cursor:pointer;">
          <input type="radio" name="categoria" value=""
            <?= empty($_GET['categoria']) ? 'checked' : '' ?>
            style="accent-color:var(--naranja);"
            onchange="this.form.submit()">
          <span style="font-size:0.85rem;color:var(--gris-claro);">Todas</span>
        </label>
      </div>

      <hr class="vs-divider" style="margin:1rem 0;">

      <!-- Ordenar -->
      <div class="filtro-grupo">
        <span class="filtro-grupo-label">Ordenar por</span>
        <select name="orden" class="vs-select" style="font-size:0.85rem;" onchange="this.form.submit()">
          <option value="">Más Relevantes</option>
          <option value="precio_asc"  <?= ($_GET['orden']??'')==='precio_asc'  ?'selected':'' ?>>Precio: Menor a Mayor</option>
          <option value="precio_desc" <?= ($_GET['orden']??'')==='precio_desc' ?'selected':'' ?>>Precio: Mayor a Menor</option>
          <option value="nombre"      <?= ($_GET['orden']??'')==='nombre'      ?'selected':'' ?>>Nombre A-Z</option>
        </select>
      </div>

      <button type="submit" class="btn-vs btn-vs-primary" style="width:100%;justify-content:center;margin-top:0.5rem;">
        <i class="fas fa-filter"></i> Aplicar
      </button>

      <?php if (!empty($_GET['categoria']) || !empty($_GET['busqueda'])): ?>
      <a href="<?= APP_URL ?>/catalogo" class="btn-vs btn-vs-ghost" style="width:100%;justify-content:center;margin-top:0.5rem;font-size:0.75rem;">
        <i class="fas fa-times"></i> Limpiar filtros
      </a>
      <?php endif; ?>
    </form>
  </aside>

  <!-- GRILLA DE PRODUCTOS -->
  <div>
    <!-- Header de resultados -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.75rem;">
      <div>
        <h2 style="font-size:2rem;font-weight:900;text-transform:uppercase;">
          Catálogo <span style="color:var(--naranja)">Completo</span>
        </h2>
        <p style="color:var(--gris-claro);font-size:0.85rem;margin-top:0.25rem;">
          <?= count($productos) ?> producto<?= count($productos) !== 1 ? 's' : '' ?> encontrado<?= count($productos) !== 1 ? 's' : '' ?>
        </p>
      </div>
    </div>

    <?php if (empty($productos)): ?>
    <div style="text-align:center;padding:5rem 2rem;color:var(--gris-claro);">
      <i class="fas fa-box-open" style="font-size:3rem;margin-bottom:1rem;opacity:0.3;"></i>
      <p style="font-size:1.1rem;">No se encontraron productos</p>
      <a href="<?= APP_URL ?>/catalogo" class="btn-vs btn-vs-outline" style="margin-top:1rem;">Ver todos</a>
    </div>
    <?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1.25rem;">
      <?php foreach ($productos as $p): ?>
      <div class="producto-card">
        <div class="producto-card-img">
          <span class="categoria-tag"><?= htmlspecialchars($p['categorias']['nombre'] ?? 'Sport') ?></span>
          <i class="fas fa-running icono-producto"></i>
        </div>
        <div class="producto-card-body">
          <div class="producto-marca"><?= htmlspecialchars($p['marcas']['nombre'] ?? '') ?></div>
          <div class="producto-nombre"><?= htmlspecialchars($p['nombre']) ?></div>
          <div style="font-size:0.75rem;color:var(--gris-claro);margin-bottom:0.75rem;">
            Stock: <?= $p['stock'] ?> unidades
          </div>
          <div class="producto-footer">
            <div class="producto-precio">Bs. <?= number_format($p['precio'], 2) ?></div>
            <div style="display:flex;gap:0.4rem;">
              <a href="<?= APP_URL ?>/producto/<?= $p['id'] ?>"
                style="width:36px;height:36px;background:var(--negro-4);border:1px solid var(--negro-4);border-radius:var(--radio);display:flex;align-items:center;justify-content:center;color:var(--gris-claro);text-decoration:none;transition:var(--transicion);"
                onmouseover="this.style.borderColor='var(--naranja)';this.style.color='var(--naranja)'"
                onmouseout="this.style.borderColor='var(--negro-4)';this.style.color='var(--gris-claro)'">
                <i class="fas fa-eye" style="font-size:0.8rem;"></i>
              </a>
              <button class="btn-agregar" onclick='addToCart(<?= json_encode($p) ?>)' title="Agregar al carrito">
                <i class="fas fa-plus"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<script src="<?= APP_URL ?>/public/js/app.js"></script>

<?php require BASE_PATH . 'includes/footer.php'; ?>