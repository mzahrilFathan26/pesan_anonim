<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
// fetch.php
session_start();
require 'db.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['admin_id']) || !isset($_SESSION['username'])) {
    // untuk keamanan, kita hanya kembalikan [] jika tidak login
    echo json_encode([]);
    exit;
}
$username = $_SESSION['username'];

$last_id = isset($_GET['last_id']) ? intval($_GET['last_id']) : 0;
$limit = 200;

if ($last_id > 0) {
    // return newer messages in ASC order so client can append
    $stmt = $conn->prepare("SELECT id, message, created_at FROM messages WHERE target_username = ? AND id > ? ORDER BY id ASC LIMIT ?");
    $stmt->bind_param('sii', $username, $last_id, $limit);
} else {
    // return recent messages (DESC)
    $stmt = $conn->prepare("SELECT id, message, created_at FROM messages WHERE target_username = ? ORDER BY id DESC LIMIT ?");
    $stmt->bind_param('si', $username, $limit);
}
$stmt->execute();
$res = $stmt->get_result();
$out = [];
while ($row = $res->fetch_assoc()) {
    $out[] = [
        'id' => (int)$row['id'],
        'message' => $row['message'],
        'created_at' => $row['created_at']
    ];
}
$stmt->close();
echo json_encode($out, JSON_UNESCAPED_UNICODE);
