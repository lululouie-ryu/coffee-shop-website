<?php
require "db.local.php";
?>

<h1>Admin CMS</h1>

<h2>Add Menu Item</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Menu name" required><br>
    <input type="number" name="price" placeholder="Price" required><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <button name="add_menu">Add</button>
</form>

<?php
// Add menu logic
if (isset($_POST['add_menu'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    $conn->query("INSERT INTO menu_items (name, price, description)
                  VALUES ('$name', '$price', '$desc')");

    echo "<p>Menu added!</p>";
}
?>

<h2>Existing Menu</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Description</th>
        <th>Action</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM menu_items WHERE status='active'");
    while ($row = $result->fetch_assoc()):
    ?>

    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['price']) ?></td>
        <td><?= htmlspecialchars($row['description']) ?></td>
        <td>
            <a href="archive.php?id=<?= $row['id'] ?>&type=menu">
                Archive
            </a>
        </td>
    </tr>

    <?php endwhile; ?>
</table>

<?php
include "db.php";

if (isset($_POST['add_menu'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $price = $conn->real_escape_string($_POST['price']);
    $desc = $conn->real_escape_string($_POST['description']);

    $conn->query("INSERT INTO menu_items (name, price, description) VALUES ('$name', '$price', '$desc')");
    header("Location: admin.php"); 
    exit;
}

if (isset($_GET['archive_id'])) {
    $id = intval($_GET['archive_id']);
    $conn->query("UPDATE menu_items SET status='archived' WHERE id=$id");
    header("Location: admin.php");
    exit;
}

$result = $conn->query("SELECT * FROM menu_items ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin CMS - Jake's Coffee</title>
<style>
    body { 
        font-family: Arial; padding: 20px; background: #f5f5f5; 
    }

    h1 { 
        color: #330000; 
    }

    form input, form textarea { 
        display: block; margin: 10px 0; width: 300px; padding: 5px; 
    }
    form button { 
        padding: 5px 10px; background-color: #ccaa66; border: none; cursor: pointer; 
    }
    table { 
        border-collapse: collapse; margin-top: 20px; width: 100%; 
    }
    table th, table td { 
        border: 1px solid #330000; padding: 8px; text-align: left; 
    }
    a { 
        text-decoration: none; color: #b0049c; 
    }
    a:hover { 
        text-decoration: underline; 
        }
</style>
</head>
<body>

<h1>Admin CMS - Menu Items</h1>

<h2>Add New Menu Item</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Menu Name" required>
    <input type="number" name="price" placeholder="Price" required>
    <textarea name="description" placeholder="Description"></textarea>
    <button name="add_menu">Add Menu</button>
</form>

<h2>Existing Menu Items</h2>
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Price</th>
    <th>Description</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['price']) ?></td>
    <td><?= htmlspecialchars($row['description']) ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <?php if($row['status'] == 'active'): ?>
            <a href="admin.php?archive_id=<?= $row['id'] ?>">Archive</a>
        <?php else: ?>
            <span style="color: grey;">Archived</span>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>

</table>
</body>
</html>
