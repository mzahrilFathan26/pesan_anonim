<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// SET TIMEZONE PHP KE WIB
date_default_timezone_set('Asia/Jakarta');

session_start();
require "db.php"; // koneksi $conn (mysqli)

// Jika belum login → redirect
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit;
}

$me = $_SESSION['admin_username'];

// Ambil semua pesan
$messages = [];
$result = $conn->query("SELECT * FROM messages ORDER BY id DESC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="anim.css">
<script src="theme.js" defer></script>
<title>Dashboard Admin</title>
<link rel="stylesheet" href="style.css">

<style>
/* Animasi ceklis tombol copy */
@keyframes checkmark {
  0% { transform: scale(0); opacity: 0; }
  50% { transform: scale(1.2); opacity: 1; }
  100% { transform: scale(1); }
}
.checkmark {
  display: inline-block;
  color: #10b981;
  font-weight: bold;
  animation: checkmark 0.5s ease forwards;
}
</style>
</head>
<body>

<div class="admin-layout">

<!-- SIDEBAR -->
<aside class="sidebar">
    <h2>Dashboard</h2>
    <p>Halo, <b><?=htmlspecialchars($me)?></b></p>

    <!-- LINK SHARE -->
    <div class="link-card">
        <label>Bagikan Link Pertanyaan</label>
        <div class="share-row">
            <input readonly id="shareInput"
            value="<?='http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . '/tanya.php?u=' . urlencode($me)?>">
            <button id="copyShare">Copy</button>
        </div>
    </div>

<!-- Theme Controls -->
<div style="margin-top:12px">
  <label style="display:block;margin-bottom:6px">Tema Warna</label>
  <div id="themeSwatches">
    <span class="theme-swatch" style="background:#2563eb" data-color="#2563eb"></span>
    <span class="theme-swatch" style="background:#ef4444" data-color="#ef4444"></span>
    <span class="theme-swatch" style="background:#10b981" data-color="#10b981"></span>
    <span class="theme-swatch" style="background:#8b5cf6" data-color="#8b5cf6"></span>
  </div>

  <div style="margin-top:10px">
    <label style="display:block;margin-bottom:6px">Dark Mode</label>
    <button id="toggleDark" class="btn-ghost">Toggle Dark</button>
  </div>

  <div style="margin-top:12px">
    <label style="display:block;margin-bottom:6px">Export</label>
    <a href="export_excel.php" class="btn-ghost" style="display:inline-block;margin-right:8px">Export CSV</a>
    <a href="export_txt.php" class="btn-ghost" style="display:inline-block">Export TXT</a>
  </div>
</div>

    <hr>
    <p class="muted">Total pesan: <?=count($messages)?></p>
    <a href="logout.php" class="logout-btn">Logout</a>
</aside>

<!-- PANEL PESAN -->
<main class="chat-panel">
    <h2>Pesan Masuk</h2>

    <div id="messages">
        <?php foreach ($messages as $msg): ?>
        <?php
            // Ambil tanggal saja (tanpa jam)
            $dt = new DateTime($msg['created_at'], new DateTimeZone('UTC'));
            $dt->setTimezone(new DateTimeZone('Asia/Jakarta'));
            $tanggal = $dt->format("d M Y"); // Hanya tanggal
        ?>
        <div class="bubble"
            onclick="openModal(<?=$msg['id']?>, `<?=htmlspecialchars($msg['message'], ENT_QUOTES)?>`, `<?=$tanggal?>`)">
            <div class="meta"><span class="time"><?=$tanggal?></span></div>
            <div class="text"><?=nl2br(htmlspecialchars($msg['message']))?></div>
        </div>
        <?php endforeach; ?>
    </div>
</main>


</div>

<!-- MODAL -->
<div id="modal" class="modal hidden">
    <div class="modal-card">
        <button id="closeModal" class="close">×</button>
        <div id="modalContent"></div>
        <div class="modal-actions">
            <button id="deleteMsg" class="btn-danger">Hapus pesan</button>
        </div>
    </div>
</div>

<script>
// --- OPEN MODAL ---
function openModal(id, text, time) {
    const modal = document.getElementById("modal");
    document.getElementById("modalContent").innerHTML = `
        <h3>Isi Pesan</h3>
        <p class="modal-time">${time}</p>
        <div class="modal-text">${text.replace(/\n/g,'<br>')}</div>
    `;
    const deleteBtn = document.getElementById("deleteMsg");
    deleteBtn.dataset.id = id;
    modal.classList.remove("hidden");
    modal.classList.add("show");
}

// --- CLOSE MODAL ---
function closeModal() {
    const modal = document.getElementById("modal");
    modal.classList.add("hidden");
    modal.classList.remove("show");
}

// klik tombol X
document.getElementById("closeModal").onclick = () => closeModal();

// klik area gelap menutup modal
document.getElementById("modal").addEventListener("click", (e) => {
    if (e.target.id === "modal") closeModal();
});

// klik isi modal TIDAK MENUTUP modal
document.querySelector(".modal-card").addEventListener("click", (e) => e.stopPropagation());

// --- DELETE PESAN ---
document.getElementById("deleteMsg").onclick = function() {
    const id = this.dataset.id;
    if(confirm("Hapus pesan ini?")) {
        fetch('delete_message.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: 'id=' + encodeURIComponent(id)
        })
        .then(res => res.text())
        .then(res => {
            if(res === 'OK') {
                const bubble = document.querySelector(`.bubble[onclick*="openModal(${id}"]`);
                if(bubble) bubble.remove();
                closeModal();
            } else {
                alert("Gagal menghapus pesan");
            }
        });
    }
};

// --- COPY LINK DENGAN ANIMASI CEKLIS ---
document.getElementById("copyShare").onclick = function() {
    const input = document.getElementById("shareInput");
    input.select();
    input.setSelectionRange(0, 99999); // Untuk mobile

    try {
        const success = document.execCommand('copy'); // Copy teks
        if (success) {
            const btn = this;
            btn.disabled = true; // sementara tombol disable
            const originalText = btn.innerText;
            btn.innerHTML = '✔'; // ganti dengan ceklis
            btn.classList.add('checkmark');

            // Kembali ke teks "Copy" setelah 1.5 detik
            setTimeout(() => {
                btn.innerText = originalText;
                btn.disabled = false;
                btn.classList.remove('checkmark');
            }, 1500);
        } else {
            alert("Gagal menyalin link");
        }
    } catch (err) {
        alert("Browser tidak mendukung copy: " + err);
    }
};
</script>

</body>
</html>
