<?php
session_start();
include "db.local.php";

$editItem = null;
$editMusic = null;

//LOGIN FOR ADMIN
if (isset($_POST['action']) && $_POST['action'] === 'admin_login') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // demo credentials
    if ($username === "ADMIN_USERNAME" && $password === "ADMIN_PASSWORD") {
        $_SESSION['admin_logged_in'] = true;
        echo "success";
    } else {
        echo "error";
    }
    exit;
}

// ADD MENUITEM
if (isset($_POST['action']) && $_POST['action'] === 'add_menu') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    $conn->query("INSERT INTO menu_items (name, price, description, status) 
                  VALUES ('$name','$price','$desc','active')");
    header("Location: index.php?admin=ManageMenu");
    exit;
}

// UPDATE MENUITEM
if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    $conn->query("UPDATE menu_items
                  SET name='$name', price='$price', description='$desc'
                  WHERE id='$id'");
    header("Location: index.php?admin=ManageMenu");
    exit;
}

// ADD MUSIC
if (isset($_POST['action']) && $_POST['action'] === 'add_music') {
    $title = $_POST['title'];
    $artist = $_POST['artist'];

    $conn->query("INSERT INTO music_list (title, artist, status)
                  VALUES ('$title', '$artist', 'active')");
    header("Location: index.php?admin=ManageMusic");
    exit;
}

// UPDATE MUSIC
if (isset($_POST['action']) && $_POST['action'] === 'update_music') {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $artist = $_POST['artist'];

    $conn->query("UPDATE music_list
                  SET title='$title', artist='$artist'
                  WHERE id='$id'");
    header("Location: index.php?admin=ManageMusic"); // redirect to music section
    exit;
}


// HANDLE EDIT LOAD VIA POST (MENU)
if (isset($_POST['action']) && $_POST['action'] === 'load_edit') {
    $id = $_POST['id'];
    $editItem = $conn->query("SELECT * FROM menu_items WHERE id='$id'")->fetch_assoc();
}
if (isset($_POST['action']) && $_POST['action'] === 'load_edit_music') {
    $id = $_POST['id'];
    $editMusic = $conn->query("SELECT * FROM music_list WHERE id='$id'")->fetch_assoc();
}



// LOAD MENU TO EDIT
if (isset($_GET['edit_item_id'])) {
    $id = $_GET['edit_item_id'];
    $editItem = $conn->query("SELECT * FROM menu_items WHERE id='$id'")->fetch_assoc();
}

if (isset($_GET['edit_music_id'])) {
    $id = $_GET['edit_music_id'];
    $editMusic = $conn->query("SELECT * FROM music_list WHERE id='$id'")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jake's Coffee Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="page">

    <div id="header">
        <h1>Jake's Coffee Shop</h1>
    </div>

    <div id="content">
        <input type="checkbox" id="navToggle">
        <label for="navToggle" class="hamburger">☰</label>

        <div class="nav-wrapper">
            <div id="nav">
                <ul>
                    <li><a href="#" data-target="Home">Home</a></li>
                    <li><a href="#" data-target="Menu">Menu</a></li>
                    <li><a href="#" data-target="Music">Music</a></li>
                    <li><a href="#" data-target="Jobs">Jobs</a></li>
                    <li class="adminDash"><a href="#" data-target="AdminHome" onclick="handleAdminClick(event)"><span style="font-weight: normal; font-size: 14px;">Admin's Dashboard</span></a></li>
                </ul>
            </div>

        
            <div id="adminNav" style="display:none;">
                <ul>
                    <li><a href="#" data-target="Home">Home</a></li>
                    <li><a href="#" data-target="ManageMenu">Manage Menu</a></li>
                    <li><a href="#" data-target="ManageMusic">Manage Music</a></li>
                </ul>
            </div>
        </div>

        <div id="mainContent">

            <section id="Home">
                <div class="mainSplit">
                    <div class="textContainer">
                        <h3>Come in and experience...</h3>
                        <ul>
                            <li>Specialty Coffee and Tea</li>
                            <li>Freshly made sandwiches</li>
                            <li>Bagels, Muffins, and Organic Snacks</li>
                            <li>Music and Poetry Readings</li>
                        </ul>

                        <p>
                            23 Pine Road<br>
                            Nottingham, NG1 5YU<br>
                            0115 932 4567
                        </p>
                    </div>

                    <div class="imageContainer">
                        <img src="assets/Cappuccino.jpg" class="coffeeimg">
                    </div>
                </div>
            </section>

            <section id="Menu">
                <h2>Menu</h2>
                <ul class="menuList">
                    <?php
                    $result = $conn->query("SELECT * FROM menu_items WHERE status='active'");
                    while ($row = $result->fetch_assoc()):
                    ?>
                        <li class="item">
                            <h3><?= htmlspecialchars($row['name']) ?> — <?= htmlspecialchars($row['price']) ?> pesos</h3>
                            <p><?= htmlspecialchars($row['description']) ?></p>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </section>

            <section id="Music">
                <h2>Playlist</h2>
                <ul class="playList">
                    <?php
                    $result = $conn->query("SELECT * FROM music_list WHERE status='active'");
                    while ($row = $result->fetch_assoc()):
                    ?>
                        <li class="song">
                            <h3><?= htmlspecialchars($row['title']) ?></h3>
                            <p>Artist: <?= htmlspecialchars($row['artist']) ?></p>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </section>

            <section id="Jobs">
                <h2>Job Openings</h2>
                <p>Barista, Cleaner, Store Manager positions available.</p>
            </section>

            <section id="AdminHome" class="adminSection" style="display:none;">
    <h2>Admin Dashboard</h2>

    <p>Welcome, Admin 👋</p>
    <p>Please choose what you want to manage:</p>

    <div class="adminActions">
        <button onclick="showSection('ManageMenu')">Manage Menu</button>
        <button onclick="showSection('ManageMusic')">Manage Music</button>
    </div>
</section>

            <!-- MANAGE MENU -->
            <section id="ManageMenu" class="adminSection" style="display:none;">
    <h2>Manage Menu</h2>

    <div class="adminActions">
        <button onclick="showSection('AddMenu')">+ Add New Menu Item</button>
        <button onclick="showSection('AdminHome')">⬅ Back to Dashboard</button>
    </div>

    <table class="adminTable">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price (₱)</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM menu_items ORDER BY id ASC");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['price']) ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td>
                <a href="#" onclick="editMenuItem(<?= $row['id'] ?>)">Edit</a> |
                <a href="archive_menu.php?id=<?= $row['id'] ?>" onclick="return confirm('Archive this item?')">Archive</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</section>


            <!-- ADD MENU -->
            <section id="AddMenu" style="display:none;">
                <h2>Add Items</h2>

                <form method="POST">
                    <input type="hidden" name="action" value="add_menu">

                    <label>Item name:</label>
                    <input type="text" name="name" required><br>

                     <label>Price:</label>
                    <input type="text" name="price" required><br>

                    <label>description:</label>
                    <input type="text" name="description" required><br>

                    <button type="submit">Save</button>
                    <button onclick="showSection('AdminHome')" type="button">Cancel</button>
                </form>
            </section>

            <section id="ManageMusic" class="adminSection" style="display:none;">
    <h2>Manage Music</h2>

    <div class="adminActions">
        <button onclick="showSection('AddMusic')">+ Add Music</button>
        <button onclick="showSection('AdminHome')">⬅ Back to Dashboard</button>
    </div>

    <table class="adminTable">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Artist</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM music_list ORDER BY id ASC");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['artist']) ?></td>
            <td>
                <a href="#" onclick="editMusic(<?= $row['id'] ?>)">Edit</a> |
                <a href="archive_music.php?id=<?= $row['id'] ?>" onclick="return confirm('Archive this music?')">Archive</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</section>


            <!-- EDIT MENU mang -->
<section id="EditMenu" style="display:none;">
    <h2>Edit Menu Item</h2>

    <?php if ($editItem): ?>
    <form method="POST" action="">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= $editItem['id'] ?>">

        <label>Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($editItem['name']) ?>" required><br><br>

        <label>Price (₱):</label><br>
        <input type="number" name="price" value="<?= htmlspecialchars($editItem['price']) ?>" required><br><br>

        <label>Description:</label><br>
        <textarea name="description"><?= htmlspecialchars($editItem['description']) ?></textarea><br><br>

        <button type="submit">Update Item</button>
        <button type="button" onclick="showSection('ManageMenu')">Cancel</button>
    </form>
    <?php endif; ?>
</section>

            <!-- ADD MUSIC mang-->
            <section id="AddMusic" style="display:none;">
                <h2>Add Music</h2>

                <form method="POST">
                    <input type="hidden" name="action" value="add_music">

                    <label>Song Title:</label>
                    <input type="text" name="title" required><br>

                    <label>Artist:</label>
                    <input type="text" name="artist" required><br>

                    <button type="submit">Save</button>
                    <button onclick="showSection('ManageMusic')" type="button">Cancel</button>
                </form>
            </section>

            <!-- EDIT MUSIC mang-->
            <section id="EditMusic" style="display:none;">
                <?php if ($editMusic): ?>
                <h2>Edit Music</h2>

                <form method="POST">
                    <input type="hidden" name="action" value="update_music">
                    <input type="hidden" name="id" value="<?= $editMusic['id'] ?>">

                    <label>Song Title:</label>
                    <input type="text" name="title" value="<?= htmlspecialchars($editMusic['title']) ?>"><br>

                    <label>Artist:</label>
                    <input type="text" name="artist" value="<?= htmlspecialchars($editMusic['artist']) ?>"><br>

                    <button type="submit">Update</button>
                    <button onclick="showSection('ManageMusic')" type="button">Cancel</button>
                </form>
                <?php endif; ?>
            </section>

        </div>
    </div>

    <div id="footer">
        <p>Copyright © 2011 Jake's Coffee House</p>
        <a href="mailto:jake@coffee.com">jake@coffee.com</a>
    </div>
</div>

            <!-- ADMIN LOGIN MODAL ------------------------------------------------------------------------------------------------------------------------->
            <div id="loginModal" class="modal">
                <div class="modal-content">
                    <h3>Admin Login</h3>

                    <input type="text" id="adminUser" placeholder="Username">
                    <input type="password" id="adminPass" placeholder="Password">

                    <p id="loginError" style="color:red; display:none;">Invalid login</p>

                    <button onclick="adminLogin()">Login</button>
                    <button onclick="closeLogin()">Cancel</button>
                </div>
            </div>

<?php if (isset($_POST['action']) && $_POST['action'] === 'load_edit'): ?>

<?php endif; ?>

<?php if (isset($_POST['action']) && $_POST['action'] === 'load_edit_music'): ?>

<?php endif; ?>

<script>

    let adminLoginIntent = false;
document.addEventListener("DOMContentLoaded", function () {
    <?php if (
        (isset($_POST['action']) && $_POST['action'] === 'load_edit') ||
        (isset($_POST['action']) && $_POST['action'] === 'load_edit_music')
    ): ?>
        <?php if ($editItem): ?>
            showSection("EditMenu");
        <?php elseif ($editMusic): ?>
            showSection("EditMusic");
        <?php endif; ?>
    <?php else: ?>
        const params = new URLSearchParams(window.location.search);
    const adminTarget = params.get("admin");

    if (adminTarget && window.isAdminLoggedIn) {
        showSection(adminTarget);
        history.replaceState(null, "", "index.php"); 
    } else {
        showSection("Home");
    }
    <?php endif; ?>
});

function handleAdminClick(event) {
    event.preventDefault();
    adminLoginIntent = true;   // user is TRYING to access admin
    openLogin(event);
}

function openLogin(event) {
    if (event) event.preventDefault();
    document.getElementById("loginModal").style.display = "block";
}

function closeLogin() {
    document.getElementById("loginModal").style.display = "none";
}

function adminLogin() {
    const user = document.getElementById("adminUser").value;
    const pass = document.getElementById("adminPass").value;

    fetch("", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `action=admin_login&username=${user}&password=${pass}`
    })
    .then(res => res.text())
    .then(data => {
        if (data.trim() === "success") {
            window.isAdminLoggedIn = true;
            adminLoginIntent = false;   // reset intent
            closeLogin();
            openAdmin();                // ✅ ONLY PLACE admin opens
        } else {
            document.getElementById("loginError").style.display = "block";
        }
    });
}

function cancelLogin() {
    adminLoginIntent = false;   // ❌ cancel admin intent
    closeLogin();
    showSection("Home");        // stay safe
}


</script>
<script>
    window.isAdminLoggedIn = <?= (!empty($_SESSION['admin_logged_in'])) ? 'true' : 'false' ?>;

    const sections = document.querySelectorAll("#mainContent section");
    const publicNavLinks = document.querySelectorAll("#nav a");
    const adminNavLinks = document.querySelectorAll("#adminNav a");
    const publicNav = document.getElementById("nav");
    const adminNav = document.getElementById("adminNav");


    function showSection(id) {
    if ((id.startsWith("Admin") || id.startsWith("Manage")) && !window.isAdminLoggedIn) {
        openLogin(new Event("click"));
        return;
    }

    sections.forEach(sec => sec.style.display = "none");
    const target = document.getElementById(id);
    if (target) target.style.display = "block";

    if (id.startsWith("Admin") || id.startsWith("Manage")) {
        publicNav.style.display = "none";
        adminNav.style.display = "block";
    } else {
        publicNav.style.display = "block";
        adminNav.style.display = "none";
    }
}

    publicNavLinks.forEach(link => {
        link.addEventListener("click", e => {
            e.preventDefault();
            showSection(link.dataset.target);
        });
    });

    adminNavLinks.forEach(link => {
        link.addEventListener("click", e => {
            e.preventDefault();
            showSection(link.dataset.target);
        });
    });

    function editMenuItem(id) {
        let form = document.createElement("form");
        form.method = "POST";
        form.action = "";

        form.innerHTML = `
            <input type="hidden" name="action" value="load_edit">
            <input type="hidden" name="id" value="${id}">
        `;

        document.body.appendChild(form);
        form.submit();

    }

    function editMusic(id) {
        let form = document.createElement("form");
        form.method = "POST";
        form.action = "";
        form.innerHTML = `
            <input type="hidden" name="action" value="load_edit_music">
            <input type="hidden" name="id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }

    function openAdmin() {
        showSection("AdminHome");
        publicNav.style.display = "none";
        adminNav.style.display = "block";
    }

</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const nav = document.getElementById('nav');
    const adminNav = document.getElementById('adminNav');
    const navToggle = document.getElementById('navToggle');
    const hamburger = document.querySelector('.hamburger');

    document.addEventListener('click', function(event) {
        // If toggle is checked AND click is NOT inside nav, adminNav, hamburger, or checkbox itself
        if(navToggle.checked &&
           !nav.contains(event.target) &&
           !adminNav.contains(event.target) &&
           !hamburger.contains(event.target) &&
           event.target !== navToggle
        ) {
            navToggle.checked = false; // Close whichever nav is open
        }
    });
});
</script>
</body>
</html>
