<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Dashboard CostMex</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  @vite(['resources/css/app.css','resources/js/app.js'])
  <!-- Chart.js y Leaflet via CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <!-- MarkerCluster (opcional si hay muchos puntos) -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css"/>
  <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
  <style>
    .kpis { display:grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
    .card { padding:14px; border-radius:12px; box-shadow: 0 2px 10px rgba(0,0,0,.06); background:#fff; }
    #map { height: 420px; border-radius: 12px; }
    .grid2 { display:grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  </style>
</head>
<body style="font-family: system-ui, sans-serif; background:#f6f7fb; padding:16px;">
  <h1 style="font-weight:700;">Dashboard de Ciencia de Datos</h1>
  <p>Panorama de préstamos, cobros, categorías y distribución geográfica.</p>

  <!-- KPIs -->
  <div class="kpis" id="kpis">
    <div class="card"><div>Total préstamos</div><h2 id="k_total_prestamos">—</h2></div>
    <div class="card"><div>Monto otorgado</div><h2 id="k_suma_prestamos">—</h2></div>
    <div class="card"><div>Total abonos</div><h2 id="k_suma_abonos">—</h2></div>
    <div class="card"><div>Promotoras activas</div><h2 id="k_promotoras">—</h2></div>
  </div>

  <div class="grid2" style="margin-top:16px;">
    <div class="card">
      <h3>Préstamos por mes</h3>
      <canvas id="chartPrestamos"></canvas>
    </div>
    <div class="card">
      <h3>Abonos por mes</h3>
      <canvas id="chartAbonos"></canvas>
    </div>
  </div>

  <div class="grid2" style="margin-top:16px;">
    <div class="card">
      <h3>Top estatus de préstamo</h3>
      <canvas id="chartEstatus"></canvas>
    </div>
    <div class="card">
      <h3>Top promotoras (por # préstamos)</h3>
      <canvas id="chartPromotoras"></canvas>
    </div>
  </div>

  <div class="card" style="margin-top:16px;">
    <h3>Mapa de usuarios/prospectos (lat/long)</h3>
    <div id="map"></div>
  </div>

  <div class="card" style="margin-top:16px;">
    <h3>Calidad de datos (nulos en columnas clave)</h3>
    <pre id="calidad" style="white-space: pre-wrap;"></pre>
  </div>

<script>
(async function init() {
  // Util: formateadores
  const money = v => (v==null? '—' : new Intl.NumberFormat('es-MX',{style:'currency',currency:'MXN'}).format(v));
  const int   = v => (v==null? '—' : new Intl.NumberFormat('es-MX').format(v));

  // 1) KPIs
  const k = await fetch('/api/kpis').then(r=>r.json());
  document.getElementById('k_total_prestamos').textContent = int(k.total_prestamos);
  document.getElementById('k_suma_prestamos').textContent  = money(k.suma_prestamos);
  document.getElementById('k_suma_abonos').textContent     = money(k.suma_abonos);
  document.getElementById('k_promotoras').textContent       = int(k.promotoras_activas);

  // 2) Series
  const s1 = await fetch('/api/series/prestamos').then(r=>r.json());
  new Chart(document.getElementById('chartPrestamos'), {
    type: 'line',
    data: { labels: s1.labels, datasets: [{ label: 'Préstamos', data: s1.data, tension:.2 }] },
    options: { responsive: true, plugins: { legend: { display: false } } }
  });

  const s2 = await fetch('/api/series/abonos').then(r=>r.json());
  new Chart(document.getElementById('chartAbonos'), {
    type: 'bar',
    data: { labels: s2.labels, datasets: [{ label: 'Abonos', data: s2.data }] },
    options: { responsive: true, plugins: { legend: { display: false } } }
  });

  // 3) Categorías
  const est = await fetch('/api/top/estatus').then(r=>r.json());
  new Chart(document.getElementById('chartEstatus'), {
    type: 'bar',
    data: { labels: est.labels, datasets: [{ label: 'Préstamos', data: est.data }] },
    options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } } }
  });

  const prom = await fetch('/api/top/promotoras').then(r=>r.json());
  new Chart(document.getElementById('chartPromotoras'), {
    type: 'bar',
    data: { labels: prom.labels, datasets: [{ label: 'Préstamos', data: prom.data }] },
    options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } } }
  });

  // 4) Mapa
  const map = L.map('map').setView([23.6,-102.55], 5);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{ attribution:'© OpenStreetMap' }).addTo(map);
  const cluster = L.markerClusterGroup();
  const pts = await fetch('/api/geo/puntos').then(r=>r.json());
  pts.forEach(p => {
    if (p.lat && p.lng) {
      const m = L.marker([p.lat, p.lng]).bindPopup(`<b>${p.nombre ?? 'Usuario'}</b><br>${p.estado ?? ''} ${p.municipio ?? ''}`);
      cluster.addLayer(m);
    }
  });
  map.addLayer(cluster);

  // 5) Calidad de datos
  const cq = await fetch('/api/calidad/nulos').then(r=>r.json());
  document.getElementById('calidad').textContent = JSON.stringify(cq, null, 2);
})();
</script>
</body>
</html>
