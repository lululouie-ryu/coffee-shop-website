<?php
require "db.local.php";
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $conn->prepare("UPDATE menu_items SET status='archived' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: index.php#ManageMenu");
