<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
// login.php
require 'db.php';
session_start();
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';

    if (!$u || !$p) $err = 'Masukkan username/email dan password.';
    else {
        $stmt = $conn->prepare("SELECT id, username, password_hash FROM admins WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param('ss', $u, $u);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            if (password_verify($p, $row['password_hash'])) {
                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                header('Location: admin.php');
                exit;
            } else $err = 'Username/email atau password salah.';
        } else $err = 'Username/email tidak ditemukan.';
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Login Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="page-center">
  <div class="card">
    <h2>Login Admin</h2>
    <?php if($err): ?><div class="alert"><?=htmlspecialchars($err)?></div><?php endif; ?>
    <form method="post">
      <input name="username" placeholder="Username or Email" required>
      <input name="password" type="password" placeholder="Password" required>
      <button type="submit" class="btn-primary">Login</button>
    </form>
    <p class="muted">Belum punya akun? <a href="register.php">Daftar</a></p>
  </div>
</body>
</html>
