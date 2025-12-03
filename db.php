<?php
// db.php - sesuaikan dengan kredensial MySQL-mu
$DB_HOST = 'sql100.infinityfree.com';
$DB_NAME = 'if0_40426311_ngl_clone';
$DB_USER = 'if0_40426311';
$DB_PASS = 'oLqVMOu7ZP';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_errno) {
    // di development tampilkan error, di production matikan
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
