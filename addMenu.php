<?php
require "db.local.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO menu_items (name, price, description, status) VALUES (?, ?, ?, 'active')");
    $stmt->bind_param("sds", $name, $price, $description);
    $stmt->execute();
    header("Location: index.php#ManageMenu"); // redirect back to admin page
}
?>

<form method="POST">
    <h2>Add Menu Item</h2>
    <input type="text" name="name" placeholder="Name" required><br>
    <input type="number" step="0.01" name="price" placeholder="Price" required><br>
    <textarea name="description" placeholder="Description" required></textarea><br>
    <button type="submit">Add</button>
</form>
