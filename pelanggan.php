<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';
$page = 'pelanggan';
$customers = db_customers();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pdo = db();
  if ($pdo) {
    $stmt = $pdo->prepare("INSERT INTO pelanggan (nama,alamat,no_hp) VALUES (?,?,?)");
    $stmt->execute([trim($_POST['nama']), trim($_POST['alamat']), trim($_POST['no_hp'])]);
  }
  $message = 'Pelanggan berhasil ditambahkan.';
  $customers = db_customers();
}
include __DIR__ . '/includes/head.php';
?>
<body>
  <div class="app-shell">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <main class="main-content">
      <?php include __DIR__ . '/includes/topbar.php'; ?>
      <section class="page-heading">
        <div><p class="section-kicker">Database</p><h1>Pelanggan</h1></div>
        <button class="primary-button" type="button" onclick="document.querySelector('[data-customer-modal]').showModal()"><span>+</span> Tambah pelanggan</button>
      </section>
      <?php if ($message): ?><div class="toast"><?= e($message) ?></div><?php endif; ?>
      <section class="panel">
        <div class="panel-header">
          <div><p class="panel-label">Daftar pelanggan</p><h2><?= count($customers) ?> kontak</h2></div>
          <input class="table-search" type="search" data-table-search="customerTable" placeholder="Cari nama atau telepon">
        </div>
        <div class="table-wrap">
          <table id="customerTable">
            <thead><tr><th>Pelanggan</th><th>Alamat</th><th>Nomor HP</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($customers as $row): ?>
              <tr>
                <td><span class="avatar"><?= initial($row['nama']) ?></span><b><?= e($row['nama']) ?></b></td>
                <td><?= e($row['alamat']) ?></td>
                <td><?= e($row['no_hp']) ?></td>
                <td><button class="row-action" type="button" aria-label="Opsi">•••</button></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>
  <dialog class="modal" data-customer-modal>
    <form method="post" class="modal-card">
      <div class="modal-header"><div><p class="panel-label">Kontak baru</p><h2>Tambah pelanggan</h2></div><button type="button" class="close-button" onclick="this.closest('dialog').close()">×</button></div>
      <label>Nama lengkap<input name="nama" required placeholder="Contoh: Putri Maharani"></label>
      <label>Alamat<textarea name="alamat" required placeholder="Alamat lengkap pelanggan"></textarea></label>
      <label>Nomor HP<input name="no_hp" required pattern="[0-9+ -]{10,16}" placeholder="08xxxxxxxxxx"></label>
      <div class="form-actions"><button type="button" class="secondary-button" onclick="this.closest('dialog').close()">Batal</button><button class="primary-button" type="submit">Simpan pelanggan</button></div>
    </form>
  </dialog>
  <script src="assets/js/app.js"></script>
</body></html>
