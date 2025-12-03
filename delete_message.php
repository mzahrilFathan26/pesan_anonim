<?php
session_start();
require "db.php";

if(!isset($_SESSION['admin_id'])) exit;

if(isset($_POST['id'])){
    $id = intval($_POST['id']);
    if($conn->query("DELETE FROM messages WHERE id=$id")){
        echo "OK";
    } else {
        echo "ERROR";
    }
}
?>
