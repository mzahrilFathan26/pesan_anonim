<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>


<?php
session_start();
require "db.php";

header("Content-Type: application/json");

// Pastikan admin login
if (!isset($_SESSION["admin_id"])) {
    echo json_encode(["ok" => false, "error" => "not_login"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["id"])) {
    echo json_encode(["ok" => false, "error" => "no_id"]);
    exit;
}

$id = intval($data["id"]);

$stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["ok" => true]);
} else {
    echo json_encode(["ok" => false, "error" => "db_fail"]);
}
