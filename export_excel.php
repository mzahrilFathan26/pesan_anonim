<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
// export_excel.php
session_start();
require 'db.php'; // expects $conn (mysqli)

if (!isset($_SESSION['admin_username'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['admin_username'];

// fetch messages for this admin
$stmt = $conn->prepare("SELECT id, message, created_at FROM messages WHERE target_username = ? ORDER BY id ASC");
$stmt->bind_param('s', $username);
$stmt->execute();
$res = $stmt->get_result();

$filename = 'messages_' . $username . '_' . date('Ymd_His') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// BOM for Excel (utf-8)
echo "\xEF\xBB\xBF";

$out = fopen('php://output', 'w');
// header row
fputcsv($out, ['ID', 'Message', 'Created At']);

// rows
while ($row = $res->fetch_assoc()) {
    fputcsv($out, [$row['id'], $row['message'], $row['created_at']]);
}
fclose($out);
exit;
