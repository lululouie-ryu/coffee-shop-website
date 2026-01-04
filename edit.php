<?php
require "db.local.php";
$id = $_GET['id'] ?? null;

if (!$id) exit("Invalid ID");

// Fetch existing data
$result = $conn->query("SELECT * FROM menu_items WHERE id=$id");
$item = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("UPDATE menu_items SET name=?, price=?, description=? WHERE id=?");
    $stmt->bind_param("sdsi", $name, $price, $description, $id);
    $stmt->execute();
    header("Location: index.php#ManageMenu");
}
?>

<form method="POST">
    <h2>Edit Menu Item</h2>
    <input type="text" name="name" value="<?= htmlspecialchars($item['name']) ?>" required><br>
    <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($item['price']) ?>" required><br>
    <textarea name="description" required><?= htmlspecialchars($item['description']) ?></textarea><br>
    <button type="submit">Save Changes</button>
</form>
