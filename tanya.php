<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
// tanya.php
// contoh: tanya.php?u=username
$target = isset($_GET['u']) ? preg_replace('/[^a-zA-Z0-9_\-]/','', $_GET['u']) : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Tanya ke <?= $target ? htmlspecialchars($target) : 'User' ?></title>
  <link rel="stylesheet" href="anim.css">
<script src="theme.js" defer></script>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body class="page">
  <main class="user-card">
    <h1>Kirimi pesan anonim <?= $target ? 'ke @' . htmlspecialchars($target) : '' ?></h1>
    <p class="muted">Tanyakan apa saja — anonim.</p>

    <form id="askForm">
      <textarea name="message" id="message" rows="5" placeholder="Tulis pesanmu..." required></textarea>
      <input type="hidden" name="target" value="<?= htmlspecialchars($target) ?>">
      <div class="row">
        <button type="submit" class="btn-primary">Kirim</button>
      </div>
    </form>

    <div id="result" class="result"></div>
  </main>
<!-- bottom nav -->
<nav class="bottom-nav" style="position:fixed;left:0;right:0;bottom:0;background:var(--card);padding:8px 12px;border-top:1px solid #eee;display:flex;gap:8px;justify-content:center;align-items:center">
  <button onclick="location.href='tanya.php'" class="btn-ghost">Home</button>
  <button onclick="alert('Bagikan link ini: ' + location.href)" class="btn-ghost">Share</button>
  <button onclick="document.getElementById('message').focus()" class="btn-primary">Tulis</button>
</nav>

<script>
async function showCheck() {
  // create overlay
  let overlay = document.createElement('div');
  overlay.className = 'check-overlay';
  overlay.innerHTML = `
    <div class="check-box" id="checkBox">
      <svg class="check-svg" viewBox="0 0 52 52" aria-hidden="true">
        <path d="M14 27 l8 8 l16 -20" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </div>
  `;
  document.body.appendChild(overlay);
  // trigger show
  requestAnimationFrame(()=> document.getElementById('checkBox').classList.add('show'));
  // hide after timeout
  setTimeout(()=> {
    document.getElementById('checkBox').classList.add('hide');
    setTimeout(()=> overlay.remove(), 700);
  }, 1000); // tampil 1s
}

document.getElementById('askForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const f = new FormData(this);
  const btn = this.querySelector('button[type=submit]');
  btn.disabled = true; btn.innerText = 'Mengirim...';
  try {
    const res = await fetch('send.php', { method:'POST', body: f });
    const text = await res.text();
    document.getElementById('result').innerText = text;
    this.reset();
    // show check animation on success
    if (res.ok) showCheck();
  } catch(e) {
    document.getElementById('result').innerText = 'Gagal mengirim pesan.';
  } finally {
    btn.disabled = false; btn.innerText = 'Kirim';
  }
});
</script>

</body>
</html>
