<?php
session_start();
require "../dbconn.php"; // your DB connection file

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../homepage.php");
    exit;
}

// ADD ITEM
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];

    // Image upload
    $targetDir = __DIR__ . "/../image/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = "image/" . $imageName;

        }
    }

    $sql = "INSERT INTO menutbl (name, price, image) VALUES ('$name', '$price', '$image')";
    $conn->query($sql);
    header("Location: adminmenu.php");
    exit;
}

// DELETE ITEM
if (isset($_GET['delete'])) {
    $productid = $_GET['delete'];
    $conn->query("DELETE FROM menutbl WHERE productid=$productid");
    header("Location: adminmenu.php");
    exit;
}

// EDIT ITEM
if (isset($_POST['edit'])) {
    $productid = $_POST['productid'];
    $name = $_POST['name'];
    $price = $_POST['price'];

    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = __DIR__ . "/../image/"; // ✅ use double underscores
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = "image/" . $imageName;
        }
    }

    if ($image != '') {
        $sql = "UPDATE menutbl SET name='$name', price='$price', image='$image' WHERE productid=$productid";
    } else {
        $sql = "UPDATE menutbl SET name='$name', price='$price' WHERE productid=$productid";
    }

    $conn->query($sql);
    header("Location: adminmenu.php");
    exit;
}

// Fetch all items
$result = $conn->query("SELECT * FROM menutbl");
if (!$result) {
    die("SQL Error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Menu</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet">
<style>
    body { margin:0; padding:0; font-family:'Marcellus', serif; background:#f8eddbff; }

    /* HEADER */
    .header {
        background:black;
        color:#e65c00;
        text-align:center;
        padding:25px;
        font-size:24px;
        font-weight:bold;
    }

    /* SIDEBAR */
    .sidebar {
        position:fixed;
        top:0;
        left:0;
        width:220px;
        height:100%;
        background:black;
        padding-top:60px;
    }
    .sidebar a {
        display:block;
        padding:12px;
        color:white;
        text-decoration:none;
    }
    .sidebar a:hover {
        background-color: #434242ff;
        color: white;
    }

    .sidebar .active {
        background-color: #e65c00;
        color: black;
    }
    /* MAIN CONTENT */
    .main {
        margin-left:200px;
        padding:20px;
    }

    h2 { text-align:center; margin:20px 0; }

    form { margin:20px auto; width:60%; text-align:center; background:#fff; padding:15px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); }

    input, button { margin:5px; padding:8px; border-radius:5px; border:1px solid #ddd; }

    button, .file-btn {
        background:#ff6600; 
        color:#fff; 
        cursor:pointer; 
        border:none; 
        padding:6px 12px;
        border-radius:5px;
    }

    button:hover, .file-btn:hover { background:#e65c00; }

    table { width:90%; margin:20px auto; border-collapse: collapse; background:#fff; }

    th, td { border:1px solid #ddd; padding:10px; text-align:center; }

    th { background:#ff6600; color:#fff; }

    img { width:80px; height:80px; object-fit:cover; border-radius:8px; }

    a { color:red; text-decoration:none; }

    input[type="file"] { display:none; }
</style>
</head>
<body>

<div class="header">Admin Dashboard</div>

<div class="sidebar">
    <a href="adminuser.php">Users</a>
    <a href="adminmenu.php" class="active">Menu</a>
    <a href="adminorder.php">Orders</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">
    <h2>Manage Menu Items</h2>

    <!-- Add Form -->
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Item Name" required>
        <input type="number" name="price" placeholder="Price" required>
        
        <!-- Custom File Upload Button -->
        <label class="file-btn">
            Upload Image
            <input type="file" name="image" required>
        </label>
        
        <button type="submit" name="add">Add Item</button>
    </form>

    <!-- Items Table -->
    <table>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Price (₹)</th>
            <th>Actions</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><img src="../<?= $row['image'] ?>" alt=""></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['price'] ?></td>
                <td>
                    <!-- Edit Form -->
                    <form method="POST" enctype="multipart/form-data" style="display:inline-block;">
                        <input type="hidden" name="productid" value="<?= $row['productid'] ?>">
                        <input type="text" name="name" value="<?= $row['name'] ?>">
                        <input type="number" name="price" value="<?= $row['price'] ?>">
                        <input type="file" name="image">
                        <button type="submit" name="edit">Update</button>
                    </form>
                    <a href="adminmenu.php?delete=<?= $row['productid'] ?>" onclick="return confirm('Delete this item?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4">No items found</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
