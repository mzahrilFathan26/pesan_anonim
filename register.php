<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
// register.php (mysqli version, kompatibel dengan db.php yang mendefinisikan $conn)
require 'db.php';
session_start();

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // simple validation
    if ($username === '' || $email === '' || $password === '') {
        $err = 'Semua field harus diisi.';
    } else {
        // cek username atau email sudah ada
        $check = $conn->prepare("SELECT id FROM admins WHERE username = ? OR email = ? LIMIT 1");
        $check->bind_param('ss', $username, $email);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $err = 'Username atau email sudah digunakan. Gunakan yang lain.';
        } else {
            // insert admin baru
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO admins (username, email, password_hash) VALUES (?, ?, ?)");
            $ins->bind_param('sss', $username, $email, $hash);
            if ($ins->execute()) {
                // set session (login otomatis setelah register)
                $_SESSION['admin_id'] = $ins->insert_id ? $ins->insert_id : $conn->insert_id;
                // beberapa file men-check $_SESSION['username'] atau $_SESSION['admin_username']
                $_SESSION['username'] = $username;
                $_SESSION['admin_username'] = $username;

                // redirect ke dashboard
                header('Location: admin.php');
                exit;
            } else {
                $err = 'Gagal membuat akun. Coba lagi.';
            }
            $ins->close();
        }
        $check->close();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Register Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="page-center">
  <div class="card">
    <h2>Buat Akun Admin</h2>

    <?php if ($err !== ''): ?>
      <div class="alert"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <form method="post">
      <input name="username" placeholder="Username" required value="<?= isset($username) ? htmlspecialchars($username) : '' ?>">
      <input name="email" type="email" placeholder="Email" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
      <input name="password" type="password" placeholder="Password" required>
      <button type="submit" class="btn-primary">Daftar & Masuk</button>
    </form>
    <p class="muted">Sudah punya akun? <a href="login.php">Login</a></p>
  </div>
</body>
</html>
