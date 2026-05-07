<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard — <?= APP_NAME ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="<?= APP_URL ?>/public/css/style.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="container" style="max-width:100%; padding:0 2rem;">
    <a class="navbar-brand" href="<?= APP_URL ?>">Valencia<span>Sports</span></a>
    <div style="margin-left:auto; display:flex; align-items:center; gap:1rem;">
      <span style="font-size:0.75rem; letter-spacing:1px; color:var(--gris-claro); text-transform:uppercase;">
        Admin Panel
      </span>
      <a href="<?= APP_URL ?>/logout" class="btn-vs btn-vs-outline" style="padding:0.4rem 1rem; font-size:0.75rem;">
        <i class="fas fa-sign-out-alt"></i> Salir
      </a>
    </div>
  </div>
</nav>

<div class="admin-layout">
  <!-- SIDEBAR -->
  <aside class="admin-sidebar">
    <div class="sidebar-brand">
      <div style="font-size:0.65rem; letter-spacing:3px; text-transform:uppercase; color:var(--gris-medio);">Panel de</div>
      <div style="font-family:'Barlow Condensed',sans-serif; font-size:1.1rem; font-weight:700; text-transform:uppercase;">Administración</div>
    </div>

    <div class="sidebar-section-label">Principal</div>
    <a href="<?= APP_URL ?>/admin" class="sidebar-link active">
      <i class="fas fa-gauge"></i> Dashboard
    </a>

    <div class="sidebar-section-label">Gestión</div>
    <a href="<?= APP_URL ?>/admin/productos" class="sidebar-link">
      <i class="fas fa-box"></i> Productos
    </a>
    <a href="<?= APP_URL ?>/admin/pedidos" class="sidebar-link">
      <i class="fas fa-shopping-bag"></i> Pedidos
    </a>
    <a href="<?= APP_URL ?>/admin/usuarios" class="sidebar-link">
      <i class="fas fa-users"></i> Usuarios
    </a>

    <div class="sidebar-section-label">Tienda</div>
    <a href="<?= APP_URL ?>" class="sidebar-link">
      <i class="fas fa-store"></i> Ver Tienda
    </a>
  </aside>

  <!-- CONTENIDO -->
  <main class="admin-content">
    <div style="margin-bottom:2rem;">
      <div style="font-size:0.7rem; letter-spacing:3px; text-transform:uppercase; color:var(--naranja); margin-bottom:0.4rem;">Panel Principal</div>
      <h1 style="font-size:2.2rem; font-weight:900; text-transform:uppercase;">Dashboard</h1>
    </div>

    <!-- KPIs -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1.25rem; margin-bottom:2rem;">
      <div class="kpi-card">
        <div class="kpi-icon"><i class="fas fa-dollar-sign"></i></div>
        <div class="kpi-valor">Bs. <?= number_format($kpis['total_ventas'], 0) ?></div>
        <div class="kpi-label">Ventas Totales</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-icon"><i class="fas fa-shopping-bag"></i></div>
        <div class="kpi-valor"><?= $kpis['total_pedidos'] ?></div>
        <div class="kpi-label">Total Pedidos</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-icon"><i class="fas fa-clock"></i></div>
        <div class="kpi-valor"><?= $kpis['pedidos_pendientes'] ?></div>
        <div class="kpi-label">Pedidos Pendientes</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-icon"><i class="fas fa-box"></i></div>
        <div class="kpi-valor"><?= $kpis['total_productos'] ?></div>
        <div class="kpi-label">Productos Activos</div>
      </div>
    </div>

    <!-- GRÁFICOS -->
    <div style="display:grid; grid-template-columns:2fr 1fr; gap:1.25rem;">
      <!-- Gráfico ventas -->
      <div class="chart-container">
        <div class="vs-card-header">
          <div class="vs-card-title">Ventas por Mes + Pronóstico</div>
        </div>
        <canvas id="ventasChart" height="110"></canvas>
      </div>

      <!-- Pronóstico -->
      <div style="display:flex; flex-direction:column; gap:1.25rem;">
        <div class="pronostico-box">
          <div class="pronostico-label">Pronóstico Próximo Mes</div>
          <div class="pronostico-valor" id="pronostico-valor">—</div>
          <div class="pronostico-meta">Promedio Móvil · 3 meses</div>
        </div>

        <div class="vs-card">
          <div class="vs-card-title" style="margin-bottom:1rem;">Método</div>
          <div style="font-size:0.8rem; color:var(--gris-claro); line-height:1.7;">
            <div style="margin-bottom:0.5rem;">📊 <strong style="color:var(--blanco);">Promedio Móvil Simple</strong></div>
            <div>Período: últimos 3 meses</div>
            <div>Datos: pedidos entregados</div>
            <div style="margin-top:0.75rem; padding-top:0.75rem; border-top:1px solid var(--negro-4);">
              Fórmula: <span style="color:var(--naranja); font-family:monospace;">PM = (M-1 + M-2 + M-3) / 3</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

<?php
$meses = []; 
foreach ($ventasMes as $v) {
  $mes = date('Y-m', strtotime($v['created_at']));
  $meses[$mes] = ($meses[$mes] ?? 0) + $v['total'];
}
ksort($meses);
$labels  = array_map(fn($m) => date('M Y', strtotime($m.'-01')), array_keys($meses));
$valores = array_values($meses);
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const valores = <?= json_encode($valores) ?>;
const labels  = <?= json_encode($labels) ?>;

// Promedio Móvil
function promedioMovil(data, n = 3) {
  if (!data.length) return 0;
  const slice = data.slice(-Math.min(n, data.length));
  return slice.reduce((a, b) => a + b, 0) / slice.length;
}

const pron = promedioMovil(valores, 3);
document.getElementById('pronostico-valor').textContent = 'Bs. ' + pron.toFixed(2);

const ctx = document.getElementById('ventasChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: [...labels, 'Próx. Mes'],
    datasets: [
      {
        label: 'Ventas Reales',
        data: [...valores, null],
        borderColor: '#ff4d00',
        backgroundColor: 'rgba(255,77,0,0.08)',
        fill: true,
        tension: 0.4,
        pointBackgroundColor: '#ff4d00',
        pointRadius: 5,
      },
      {
        label: 'Pronóstico',
        data: [...Array(valores.length).fill(null), pron],
        borderColor: '#ffffff',
        backgroundColor: 'rgba(255,255,255,0.05)',
        borderDash: [6, 4],
        pointBackgroundColor: '#ffffff',
        pointRadius: 8,
        pointStyle: 'rectRot',
      }
    ]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        labels: { color: '#888', font: { family: 'Barlow', size: 12 }, boxWidth: 20 }
      },
      tooltip: {
        backgroundColor: '#111',
        borderColor: '#333',
        borderWidth: 1,
        callbacks: { label: ctx => ' Bs. ' + (ctx.raw || 0).toFixed(2) }
      }
    },
    scales: {
      x: { ticks: { color: '#555', font: { family: 'Barlow' } }, grid: { color: 'rgba(255,255,255,0.04)' } },
      y: { ticks: { color: '#555', callback: v => 'Bs. ' + v }, grid: { color: 'rgba(255,255,255,0.04)' }, beginAtZero: true }
    }
  }
});
</script>
</body>
</html>