<?php
require "db.local.php";

if (!isset($_GET['id']) || !isset($_GET['type'])) {
    die("Invalid request.");
}

$id   = intval($_GET['id']);
$type = $_GET['type'];

if ($type === "menu") {
    $conn->query("UPDATE menu_items SET status='archived' WHERE id=$id");
}

if ($type === "music") {
    $conn->query("UPDATE music_list SET status='archived' WHERE id=$id");
}

header("Location: admin.php");
exit;
?>
