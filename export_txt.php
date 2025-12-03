<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
// export_txt.php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_username'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['admin_username'];
$stmt = $conn->prepare("SELECT id, message, created_at FROM messages WHERE target_username = ? ORDER BY id ASC");
$stmt->bind_param('s', $username);
$stmt->execute();
$res = $stmt->get_result();

$filename = 'messages_' . $username . '_' . date('Ymd_His') . '.txt';
header('Content-Type: text/plain; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

while ($row = $res->fetch_assoc()) {
    echo "ID: " . $row['id'] . PHP_EOL;
    echo "At: " . $row['created_at'] . PHP_EOL;
    echo "Message:" . PHP_EOL;
    echo $row['message'] . PHP_EOL;
    echo str_repeat('-', 60) . PHP_EOL;
}
exit;
