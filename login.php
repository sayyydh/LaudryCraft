<?php
require_once __DIR__ . '/includes/helpers.php';
$error = '';
$page = 'masuk';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (trim($_POST['username'] ?? '') !== '' && trim($_POST['password'] ?? '') !== '') {
    $_SESSION['name'] = 'Naya';
    header('Location: index.php');
    exit;
  }
  $error = 'Masukkan username dan password.';
}
require_once __DIR__ . '/includes/head.php';
?>
<body class="login-page">
  <section class="login-art">
    <a class="brand brand--light" href="login.php"><span class="brand-mark"><i></i><i></i><i></i></span><span>Laundry<span>Crafty</span></span></a>
    <div class="laundry-visual">
      <div class="machine"><div class="machine-door"></div><span>Crafty 01</span></div>
      <div class="cloth cloth--one"></div><div class="cloth cloth--two"></div>
    </div>
  </section>
  <section class="login-form-wrap">
    <form method="post" class="login-form">
      <p class="section-kicker">Area staf</p>
      <h1>Selamat datang kembali.</h1>
      <p>Masuk untuk mengelola laundry hari ini.</p>
      <?php if ($error): ?><div class="form-error"><?= e($error) ?></div><?php endif; ?>
      <label>Username<input name="username" autocomplete="username" required placeholder="nama pengguna"></label>
      <label>Password<input name="password" type="password" autocomplete="current-password" required placeholder="••••••••"></label>
      <button class="primary-button login-button" type="submit">Masuk ke dashboard <span>→</span></button>
    </form>
  </section>
  <script src="assets/js/app.js"></script>
</body></html>
