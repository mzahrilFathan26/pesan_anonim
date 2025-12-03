<?php
// Debug agar error terlihat saat testing
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'db.php';

// Pastikan hanya POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

// Ambil input
$target  = isset($_POST['target']) ? trim($_POST['target']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validasi
if ($message === '') {
    echo "Pesan tidak boleh kosong.";
    exit;
}

// Jika target tidak dikirim → set default
if ($target === '') {
    $target = 'unknown';
}

// Siapkan query
$stmt = $conn->prepare("INSERT INTO messages (target_username, message, created_at) VALUES (?, ?, NOW())");
$stmt->bind_param('ss', $target, $message);

// Eksekusi
if ($stmt->execute()) {
    echo "OK"; // nanti kamu bisa buat animasi ceklis dari ini
} else {
    http_response_code(500);
    echo "Database error: " . $conn->error;
}

$stmt->close();
