<?php
session_start();
require "../dbconn.php";

$message = '';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $user_password = $_POST['user_password'];

    $stmt = $conn->prepare("SELECT * FROM signuptbl WHERE email=? AND role='admin' LIMIT 1");
    if (!$stmt) die("Prepare failed: " . $conn->error);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();

    if ($user) {
        if ($user['user_password'] === $user_password) {
            $_SESSION['id'] = $user['id']; // Use 'id' for consistency
            $_SESSION['role'] = $user['role'];
            $_SESSION['firstname'] = $user['firstname'];
            header("Location: adminuser.php");
            exit;
        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "Admin user not found.";
    }
    $stmt->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet">
  

<style>
    * {
  font-family: "Marcellus", serif;
  font-weight: 400;
  font-style: normal;
  box-sizing: border-box;
}
    body {
      
        background: #fbebdaff;  
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .login-box {
        background: white;
        padding: 40px 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(7, 3, 0, 0.2);
        width: 350px;
        animation: fadeIn 0.8s ease-in-out;
        text-align: center;
    }
      
    

    h2 {
        margin-bottom: 20px;
        font-size: 26px;
        color: #000;
    }

    input[type="email"], 
    input[type="password"], 
    input[type="submit"] {
        width: 100%;            
        padding: 12px;
        margin: 10px 0;
        border-radius: 8px;
        font-size: 15px;
        box-sizing: border-box;   
    }

    input[type="email"], 
    input[type="password"] {
        border: 1px solid #ccc;
        outline: none;
        transition: 0.3s;
    }

    input[type="email"]:focus, 
    input[type="password"]:focus {
        border-color: #ff6600;
        box-shadow: 0 0 5px rgba(255,102,0,0.4);
    }

    input[type="submit"] {
        background: #000;
        color: white;
        border: none;
        cursor: pointer;
        transition: 0.3s;
    }

    input[type="submit"]:hover {
        background: #ff6600;
        transform: translateY(-2px);
    }

    .error {
        color: red;
        margin-bottom: 15px;
        font-size: 14px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>

<div class="login-box">
    <h2>🔐 Admin Login</h2>
    <?php if ($message) echo "<p class='error'>$message</p>"; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="📧 Email" required>
        <input type="password" name="user_password" placeholder="🔑 Password" required>
        <input type="submit" name="login" value="Login">
    </form>
</div>

</body>
</html>
