<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';
$page = 'layanan';
$services = db_services();
include __DIR__ . '/includes/head.php';
?>
<body>
  <div class="app-shell">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <main class="main-content">
      <?php include __DIR__ . '/includes/topbar.php'; ?>
      <section class="page-heading"><div><p class="section-kicker">Menu harga</p><h1>Layanan laundry</h1></div></section>
      <section class="service-grid">
        <?php foreach ($services as $index => $service): ?>
        <article class="service-card">
          <div class="service-number">0<?= $index + 1 ?></div>
          <div class="service-symbol"><?= $index === 0 ? '◌' : ($index === 1 ? '✣' : '↯') ?></div>
          <p>Layanan <?= $index + 1 ?></p>
          <h2><?= e($service['nama_layanan']) ?></h2>
          <strong><?= format_rupiah($service['harga_per_kg']) ?><span>/ kg</span></strong>
          <p class="service-description"><?= e($service['deskripsi'] ?? 'Penanganan cucian dengan rapi') ?></p>
        </article>
        <?php endforeach; ?>
      </section>
    </main>
  </div>
  <script src="assets/js/app.js"></script>
</body></html>
