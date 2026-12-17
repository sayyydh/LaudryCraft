<aside class="sidebar" id="sidebar">
  <a class="brand" href="index.php" aria-label="LaundryCrafty dashboard">
    <span class="brand-mark"><i></i><i></i><i></i></span>
    <span>Laundry<span>Crafty</span></span>
  </a>
  <nav class="side-nav" aria-label="Navigasi utama">
    <a class="<?= $page === 'dashboard' ? 'active' : '' ?>" href="index.php"><span class="nav-icon">⌂</span><span>Dashboard</span></a>
    <a class="<?= $page === 'pelanggan' ? 'active' : '' ?>" href="pelanggan.php"><span class="nav-icon">P</span><span>Pelanggan</span></a>
    <a class="<?= $page === 'layanan' ? 'active' : '' ?>" href="layanan.php"><span class="nav-icon">≋</span><span>Layanan</span></a>
    <a class="<?= $page === 'transaksi' ? 'active' : '' ?>" href="transaksi.php"><span class="nav-icon">▤</span><span>Transaksi</span></a>
    <a class="<?= $page === 'laporan' ? 'active' : '' ?>" href="laporan.php"><span class="nav-icon">↗</span><span>Laporan</span></a>
  </nav>
  <div class="sidebar-footer">
    <div class="profile-mini">
      <div class="profile-avatar">NS</div>
      <div><strong>Naya Sari</strong><span>Administrator</span></div>
    </div>
    <a class="logout-link" href="logout.php" title="Keluar">↪</a>
  </div>
</aside>
