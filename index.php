<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
// index.php - redirect cepat ke tanya.php (bisa diubah jika mau homepage custom)
header("Location: tanya.php");
exit;
