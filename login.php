<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Auth;
use App\Database;
use App\User;

Auth::start();
if (Auth::check()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $db = new Database();
    $userModel = new User($db);

    if (Auth::login($username, $password, $userModel)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Staff – HOLA Laundry</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;800&display=swap">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.html">
    <svg width="34" height="34" viewBox="0 0 34 34" aria-hidden="true"><rect x="3" y="3" width="28" height="28" rx="7" fill="var(--biru)"/><circle cx="17" cy="19" r="8" fill="none" stroke="#fff" stroke-width="2.5"/><path d="M11.5 19c2-2.5 3.5 2.5 5.5 0s3.5 2.5 5.5 0" fill="none" stroke="#fff" stroke-width="2"/><circle cx="9" cy="9" r="1.6" fill="var(--kuning)"/><circle cx="13" cy="9" r="1.6" fill="#fff"/></svg>
    <span>HOLA <small>Portal Staff &amp; Kasir</small></span>
  </a>
  <nav id="nav">
    <a href="index.html">← Portal Pelanggan</a>
    <button id="themeBtn" type="button">Mode gelap</button>
  </nav>
</header>

<main class="container" style="max-width:460px">
  <h1>Login Staff</h1>
  <p class="lead">Masuk sebagai <strong>Kasir</strong> atau <strong>Admin</strong> untuk mengelola transaksi laundry.</p>

  <form method="POST" class="tiket">
    <?php if ($error): ?>
      <div class="alert err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <label for="username">Username</label>
    <input id="username" name="username" required autocomplete="username" placeholder="admin atau kasir">

    <label for="password">Password</label>
    <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••">

    <div style="margin-top:18px">
      <button class="btn" type="submit" style="width:100%">Masuk</button>
    </div>
    <p class="hint" style="margin-top:12px">Akun demo:<br>Admin: <code>admin</code> / <code>admin123</code><br>Kasir: <code>kasir</code> / <code>kasir123</code></p>
  </form>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
  function setTheme(t){$('html').attr('data-theme',t);$('#themeBtn').text(t==='dark'?'Mode terang':'Mode gelap');localStorage.setItem('hola-theme',t);}
  setTheme(localStorage.getItem('hola-theme')||'light');
  $('#themeBtn').on('click',()=>setTheme($('html').attr('data-theme')==='dark'?'light':'dark'));
</script>
</body>
</html>