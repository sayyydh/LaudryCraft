<header class="topbar">
  <button class="menu-button" id="menuButton" type="button" aria-label="Buka navigasi">☰</button>
  <div class="search-box">
    <span>⌕</span>
    <input id="globalSearch" type="search" placeholder="Cari pelanggan atau transaksi..." autocomplete="off">
  </div>
  <div class="top-actions">
    <button class="icon-button" type="button" aria-label="Notifikasi">♢<i></i></button>
    <span class="date-chip"><?= format_date(date('Y-m-d'), true) ?></span>
  </div>
</header>
