<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';
$page = 'dashboard';
$today = date('Y-m-d');
$stats = db_stats();
$recent = db_recent_transactions();
$chart = db_revenue_chart();
include __DIR__ . '/includes/head.php';
?>
<body>
  <div class="app-shell">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <main class="main-content">
      <?php include __DIR__ . '/includes/topbar.php'; ?>

      <section class="page-heading">
        <div>
          <p class="section-kicker">Ringkasan hari ini</p>
          <h1>Halo, <?= e($_SESSION['name'] ?? 'Naya') ?>.</h1>
        </div>
        <a class="primary-button" href="transaksi.php"><span>+</span> Transaksi baru</a>
      </section>

      <section class="stat-grid" aria-label="Ringkasan laundry">
        <article class="stat-card stat-card--ink">
          <div class="stat-icon">Rp</div>
          <p>Pendapatan hari ini</p>
          <strong><?= format_rupiah($stats['today_revenue']) ?></strong>
          <small><b>+12%</b> dari kemarin</small>
        </article>
        <article class="stat-card">
          <div class="stat-icon stat-icon--sun">#</div>
          <p>Transaksi aktif</p>
          <strong><?= e($stats['active']) ?></strong>
          <small><?= e($stats['process']) ?> sedang diproses</small>
        </article>
        <article class="stat-card">
          <div class="stat-icon stat-icon--coral">✓</div>
          <p>Cucian selesai</p>
          <strong><?= e($stats['completed']) ?></strong>
          <small>Siap dijemput</small>
        </article>
        <article class="stat-card">
          <div class="stat-icon stat-icon--blue">P</div>
          <p>Total pelanggan</p>
          <strong><?= e($stats['customers']) ?></strong>
          <small>Pelanggan terdaftar</small>
        </article>
      </section>

      <section class="dashboard-grid">
        <article class="panel revenue-panel">
          <div class="panel-header">
            <div>
              <p class="panel-label">Pendapatan</p>
              <h2>7 hari terakhir</h2>
            </div>
            <select id="revenueRange" class="compact-select" aria-label="Rentang pendapatan">
              <option value="7">7 hari</option>
              <option value="30">30 hari</option>
            </select>
          </div>
          <div class="chart-wrap">
            <canvas id="revenueChart" aria-label="Grafik pendapatan 7 hari"></canvas>
          </div>
        </article>

        <article class="panel status-panel">
          <div class="panel-header">
            <div>
              <p class="panel-label">Operasional</p>
              <h2>Status cucian</h2>
            </div>
          </div>
          <div class="status-ring">
            <div class="ring" style="--progress: <?= $stats['ring'] ?>%">
              <div><strong><?= e($stats['active']) ?></strong><span>aktif</span></div>
            </div>
          </div>
          <div class="status-legend">
            <span><i class="dot dot--process"></i>Diproses <b><?= e($stats['process']) ?></b></span>
            <span><i class="dot dot--ready"></i>Selesai <b><?= e($stats['ready']) ?></b></span>
            <span><i class="dot dot--picked"></i>Diambil <b><?= e($stats['picked']) ?></b></span>
          </div>
        </article>
      </section>

      <section class="panel transaction-panel">
        <div class="panel-header">
          <div>
            <p class="panel-label">Aktivitas terkini</p>
            <h2>Transaksi terbaru</h2>
          </div>
          <a class="text-link" href="transaksi.php">Lihat semua <span>→</span></a>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>Nota</th><th>Pelanggan</th><th>Layanan</th><th>Masuk</th><th>Total</th><th>Status</th></tr>
            </thead>
            <tbody>
              <?php if (!$recent): ?>
                <tr><td colspan="6" class="empty-state">Belum ada transaksi. <a href="transaksi.php">Buat transaksi pertama</a></td></tr>
              <?php else: foreach ($recent as $row): ?>
                <tr>
                  <td><b><?= e($row['nota']) ?></b></td>
                  <td><span class="avatar"><?= initial($row['nama']) ?></span><?= e($row['nama']) ?></td>
                  <td><?= e($row['nama_layanan']) ?></td>
                  <td><?= format_date($row['tanggal_masuk']) ?></td>
                  <td><b><?= format_rupiah($row['total_harga']) ?></b></td>
                  <td><span class="status-badge status-badge--<?= status_class($row['status']) ?>"><?= e($row['status']) ?></span></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>
  <script>
    window.REVENUE_DATA = <?= json_encode($chart) ?>;
  </script>
  <script src="assets/js/app.js"></script>
</body>
</html>
