<?php require BASE_PATH . 'includes/header.php'; ?>

<h2><i class="fas fa-chart-line text-primary me-2"></i>Dashboard Administrativo</h2>

<!-- KPIs -->
<div class="row mb-4">
  <div class="col-md-3">
    <div class="card bg-primary text-white text-center p-3">
      <i class="fas fa-dollar-sign fa-2x mb-2"></i>
      <h3>Bs. <?= number_format($kpis['total_ventas'], 2) ?></h3>
      <p class="mb-0">Ventas Totales</p>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-success text-white text-center p-3">
      <i class="fas fa-shopping-bag fa-2x mb-2"></i>
      <h3><?= $kpis['total_pedidos'] ?></h3>
      <p class="mb-0">Total Pedidos</p>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-warning text-white text-center p-3">
      <i class="fas fa-clock fa-2x mb-2"></i>
      <h3><?= $kpis['pedidos_pendientes'] ?></h3>
      <p class="mb-0">Pedidos Pendientes</p>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-info text-white text-center p-3">
      <i class="fas fa-box fa-2x mb-2"></i>
      <h3><?= $kpis['total_productos'] ?></h3>
      <p class="mb-0">Productos Activos</p>
    </div>
  </div>
</div>

<!-- Gráficos -->
<div class="row">
  <div class="col-md-8">
    <div class="card p-3 mb-4">
      <h5>Ventas por Mes + Pronóstico</h5>
      <canvas id="ventasChart" height="120"></canvas>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 mb-4">
      <h5>Pronóstico Próximo Mes</h5>
      <div class="text-center py-4">
        <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
        <h2 class="text-primary" id="pronostico-valor">Calculando...</h2>
        <p class="text-muted">Basado en promedio móvil (3 meses)</p>
        <div class="alert alert-info mt-3">
          <small>Método: Promedio Móvil Simple<br>Período de análisis: 6 meses</small>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
// Preparar datos para Chart.js
$meses = []; $totalesPorMes = [];
foreach ($ventasMes as $v) {
    $mes = date('Y-m', strtotime($v['created_at']));
    $meses[$mes] = ($meses[$mes] ?? 0) + $v['total'];
}
ksort($meses);
$labels = array_keys($meses);
$valores = array_values($meses);
$labelsNombres = array_map(fn($m) => date('M Y', strtotime($m . '-01')), $labels);
?>

<script>
const labels = <?= json_encode($labelsNombres) ?>;
const valores = <?= json_encode($valores) ?>;

// Promedio Móvil (últimos 3 meses)
function promedioMovil(data, n = 3) {
  if (data.length < n) return data.length ? data[data.length - 1] : 0;
  const slice = data.slice(-n);
  return slice.reduce((a, b) => a + b, 0) / n;
}

const pronostico = promedioMovil(valores, 3);
document.getElementById('pronostico-valor').textContent = 'Bs. ' + pronostico.toFixed(2);

const ctx = document.getElementById('ventasChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: [...labels, 'Próximo Mes'],
    datasets: [
      {
        label: 'Ventas Reales (Bs.)',
        data: [...valores, null],
        borderColor: '#0d6efd',
        backgroundColor: 'rgba(13,110,253,0.1)',
        fill: true,
        tension: 0.4
      },
      {
        label: 'Pronóstico (Bs.)',
        data: [...Array(valores.length).fill(null), pronostico],
        borderColor: '#dc3545',
        backgroundColor: 'rgba(220,53,69,0.1)',
        borderDash: [5,5],
        pointRadius: 8,
        pointBackgroundColor: '#dc3545'
      }
    ]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { position: 'top' },
      tooltip: {
        callbacks: {
          label: ctx => 'Bs. ' + (ctx.raw || 0).toFixed(2)
        }
      }
    },
    scales: {
      y: { beginAtZero: true, ticks: { callback: v => 'Bs. ' + v } }
    }
  }
});
</script>

<?php require BASE_PATH . 'includes/footer.php'; ?>