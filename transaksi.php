<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';
$page = 'transaksi';
$pdo = db();
$customers = db_customers();
$services = db_services();
$transactions = db_recent_transactions();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $berat = (float)$_POST['berat'];
  $idLayanan = (int)$_POST['id_layanan'];
  $service = null;
  foreach ($services as $item) if ((int)$item['id_layanan'] === $idLayanan) $service = $item;
  $total = $berat * (float)($service['harga_per_kg'] ?? 7000);
  if ($pdo) {
    $stmt = $pdo->prepare("INSERT INTO transaksi (id_pelanggan,id_layanan,tanggal_masuk,tanggal_selesai,berat,total_harga,status) VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([(int)$_POST['id_pelanggan'],$idLayanan,$_POST['tanggal_masuk'],$_POST['tanggal_selesai'],$berat,$total,'Proses']);
  }
  $message = 'Transaksi baru berhasil dibuat.';
  $transactions = db_recent_transactions();
}
include __DIR__ . '/includes/head.php';
?>
<body>
  <div class="app-shell">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <main class="main-content">
      <?php include __DIR__ . '/includes/topbar.php'; ?>
      <section class="page-heading">
        <div><p class="section-kicker">Operasional</p><h1>Transaksi laundry</h1></div>
        <button class="primary-button" type="button" onclick="document.querySelector('[data-transaction-modal]').showModal()"><span>+</span> Buat transaksi</button>
      </section>
      <?php if ($message): ?><div class="toast"><?= e($message) ?></div><?php endif; ?>
      <section class="panel">
        <div class="panel-header">
          <div><p class="panel-label">Semua pesanan</p><h2>Daftar transaksi</h2></div>
          <input class="table-search" type="search" data-table-search="transactionTable" placeholder="Cari transaksi">
        </div>
        <div class="table-wrap">
          <table id="transactionTable">
            <thead><tr><th>Nota</th><th>Pelanggan</th><th>Layanan</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($transactions as $row): ?>
              <tr>
                <td><b><?= e($row['nota']) ?></b></td>
                <td><span class="avatar"><?= initial($row['nama']) ?></span><?= e($row['nama']) ?></td>
                <td><?= e($row['nama_layanan']) ?></td>
                <td><?= format_date($row['tanggal_masuk']) ?></td>
                <td><b><?= format_rupiah($row['total_harga']) ?></b></td>
                <td><span class="status-badge status-badge--<?= status_class($row['status']) ?>"><?= e($row['status']) ?></span></td>
                <td><button class="row-action" type="button" aria-label="Tindakan">•••</button></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>
  <dialog class="modal transaction-modal" data-transaction-modal>
    <form method="post" class="modal-card">
      <div class="modal-header"><div><p class="panel-label">Pesanan baru</p><h2>Buat transaksi</h2></div><button type="button" class="close-button" onclick="this.closest('dialog').close()">×</button></div>
      <div class="form-grid">
        <label>Pelanggan<select name="id_pelanggan" required><option value="">Pilih pelanggan</option><?php foreach ($customers as $customer): ?><option value="<?= e($customer['id_pelanggan']) ?>"><?= e($customer['nama']) ?></option><?php endforeach; ?></select></label>
        <label>Layanan<select name="id_layanan" id="serviceSelect" required><option value="">Pilih layanan</option><?php foreach ($services as $service): ?><option value="<?= e($service['id_layanan']) ?>" data-price="<?= e($service['harga_per_kg']) ?>"><?= e($service['nama_layanan']) ?></option><?php endforeach; ?></select></label>
        <label>Berat cucian (kg)<input name="berat" id="weightInput" type="number" min="1" step="0.1" value="3" required></label>
        <label>Tanggal masuk<input name="tanggal_masuk" type="date" value="<?= date('Y-m-d') ?>" required></label>
        <label>Tanggal selesai<input name="tanggal_selesai" type="date" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" required></label>
        <div class="total-preview"><span>Total estimasi</span><strong id="totalPreview">Rp 21.000</strong></div>
      </div>
      <div class="form-actions"><button type="button" class="secondary-button" onclick="this.closest('dialog').close()">Batal</button><button class="primary-button" type="submit">Simpan transaksi</button></div>
    </form>
  </dialog>
  <script src="assets/js/app.js"></script>
</body></html>
