<?php
session_start();
require "../dbconn.php"; // adjust path if needed

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../homepage.php");
    exit;
}

// Handle search
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $sql = "SELECT id, firstname, lastname, email, contactno, role 
            FROM signuptbl 
            WHERE firstname LIKE '%$search%' 
               OR lastname LIKE '%$search%' 
               OR email LIKE '%$search%' 
               OR contactno LIKE '%$search%' 
               OR role LIKE '%$search%' 
            ORDER BY id DESC";
} else {
    $sql = "SELECT id, firstname, lastname, email, contactno, role 
            FROM signuptbl 
            ORDER BY id DESC";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Report | Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet">
<style>
    body {
        margin: 0;
        font-family: 'Marcellus', serif;
        background:#f8eddbff;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    header {
        width: 100%;
        background-color: black ;
        color: #e65c00; 
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        letter-spacing: 1px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        padding:20px ;
    }

    .main {
        display: flex;
        flex: 1;
    }

    .sidebar {
        width: 220px;
        background-color: #000000;
        display: flex;
        flex-direction: column;
        box-shadow: 2px 0 6px rgba(0,0,0,0.1);
    }

    .sidebar a {
        padding: 15px 20px;
        text-decoration: none;
        color: white;
        display: block;
        font-weight: bold;
        transition: 0.3s;
    }

    .sidebar a:hover {
        background-color: #434242ff;
        padding-left: 30px;
    }

    .sidebar .active {
        background-color: #e65c00;
        color: black;
    }

    .content {
        flex: 1;
        padding: 20px;
    }
     
    .content h2{
        
        margin-bottom:50px;
    }

    /* Search box aligned to left */
    .search-box {
        margin-bottom: 20px;
        display: flex;
        align-items: center;

        gap: 10px;
        justify-content: flex-end;
       
    }

    .search-box input[type="text"] {
        padding: 8px;
        width: 300px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .search-box button {
        padding: 8px 12px;
        background: #e65c00;
        border: none;
        color: white;
        font-weight: bold;
        border-radius: 4px;
        cursor: pointer;
        transition: 0.3s;
    }

    .search-box button:hover {
        background: #e65c00;
    }

    .search-box a {
        text-decoration: none;
        font-weight: bold;
        color: #e65c00;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    table th, table td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    table th {
        background: #e65c00;
        color: white;
    }

    table tr:hover {
        background: #f1f1f1;
    }
</style>
</head>
<body>

<header>Admin Dashboard</header>

<div class="main">
    <div class="sidebar">
        <a href="adminuser.php" class="active">Users</a>
        <a href="adminmenu.php">Menu</a>
        <a href="adminorder.php">Orders</a>
        <a href="adminlogout.php">Logout</a>
    </div>

    <div class="content">
        <h2>Registered Users Report</h2>

        <!-- Search Box aligned left -->
        <form method="get" class="search-box">
            <input type="text" name="search" placeholder="Search by name, email, contact, role..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
            <a href="adminuser.php">Reset</a>
        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Contact No</th>
                <th>Role</th>
            </tr>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['firstname']) ?></td>
                        <td><?= htmlspecialchars($row['lastname']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['contactno']) ?></td>
                        <td><?= htmlspecialchars($row['role']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No users found.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

</body>
</html>
