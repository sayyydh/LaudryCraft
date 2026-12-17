<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';
$page = 'laporan';
$chart = db_revenue_chart();
include __DIR__ . '/includes/head.php';
?>
<body>
  <div class="app-shell">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <main class="main-content">
      <?php include __DIR__ . '/includes/topbar.php'; ?>
      <section class="page-heading">
        <div><p class="section-kicker">Keuangan</p><h1>Laporan pendapatan</h1></div>
        <button class="secondary-button" type="button" onclick="window.print()">Cetak laporan</button>
      </section>
      <section class="report-toolbar panel">
        <div><label>Periode mulai<input type="date" value="<?= date('Y-m-d', strtotime('-7 days')) ?>"></label></div>
        <div><label>Sampai tanggal<input type="date" value="<?= date('Y-m-d') ?>"></label></div>
        <button class="primary-button" type="button">Terapkan filter</button>
      </section>
      <section class="dashboard-grid">
        <article class="panel revenue-panel">
          <div class="panel-header"><div><p class="panel-label">Performa</p><h2>Pendapatan periode</h2></div></div>
          <div class="chart-wrap"><canvas id="revenueChart" aria-label="Grafik pendapatan"></canvas></div>
        </article>
        <article class="panel report-summary">
          <p class="panel-label">Ringkasan periode</p>
          <strong><?= format_rupiah(array_sum(array_column($chart,'total'))) ?></strong>
          <span>Total pendapatan</span>
          <hr>
          <div><span>Pesanan selesai</span><b>42</b></div>
          <div><span>Berat cucian</span><b>186 kg</b></div>
        </article>
      </section>
    </main>
  </div>
  <script>window.REVENUE_DATA = <?= json_encode($chart) ?>;</script>
  <script src="assets/js/app.js"></script>
</body></html>
