<?php
require 'db.php';
// Buat akun admin default (admin / admin123) jika tabel masih kosong
if ($db->query("SELECT COUNT(*) c FROM admin")->fetch_assoc()['c'] == 0) {
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $db->query("INSERT INTO admin (username,password) VALUES ('admin','$hash')");
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $db->prepare("SELECT * FROM admin WHERE username=?");
    $st->bind_param('s', $_POST['username']);
    $st->execute();
    $u = $st->get_result()->fetch_assoc();
    if ($u && password_verify($_POST['password'], $u['password'])) {
        $_SESSION['admin'] = $u['username'];
        header('Location: barang.php'); exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin - Warung</title><link rel="stylesheet" href="style.css"></head>
<body class="login-body">
<form method="post" class="login-box">
  <h2>🏪 Warung Admin</h2>
  <?php if ($error): ?><div class="alert"><?= h($error) ?></div><?php endif; ?>
  <label>Username</label><input name="username" required autofocus>
  <label>Password</label><input type="password" name="password" required>
  <button class="btn">Masuk</button>
</form>
</body></html>
