<?php
session_start();
require "dbconn.php";

$message = '';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $user_password = $_POST['user_password'];

    $stmt = $conn->prepare("SELECT * FROM signuptbl WHERE email=? AND role='user' LIMIT 1");
    if (!$stmt) die("Prepare failed: " . $conn->error);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();

    if ($user) {
        if ($user['user_password'] === $user_password) { // plain-text check
            // ✅ FIXED: Use same session key as place_order.php expects
            $_SESSION['id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['firstname'] = $user['firstname'];

            header("Location: menu.php");
            exit;
        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "User not found.";
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Page</title>
<link rel="stylesheet" href="homepage.css" />
<link rel="stylesheet" href="login.css" />
<link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet">
</head>
<body>
  <?php include 'navbar.php'; ?>

  <main>
    <div class="login-container">
      <h1>Welcome Back</h1>
      <?php if($message) echo "<p style='text-align:center;color:red;'>$message</p>"; ?>
      <form id="loginForm" method="POST">
        <div class="input-group">
          <label for="email">Email ID</label>
          <input type="email" id="email" name="email" placeholder="Enter your email" />
          <small class="error" id="emailError"></small>
        </div>

        <div class="input-group">
          <label for="password">Password</label>
          <input type="password" id="user_password" name="user_password" placeholder="Enter your password" />
          <small class="error" id="passwordError"></small>
        </div>

        <button type="submit" id="loginButton" name="login">LOGIN</button>
        <p class="signup-link">
          Don’t have an account? 
          <a href="signup.php">Create a new account</a>
        </p>
      </form>
    </div>
  </main>

  <footer class="footer">
    <div class="footer-column">
      <h3>CampusBite</h3>
      <p>&copy; 2025 CampusBite | All Rights Reserved</p>
    </div>
    <div class="footer-column">
      <h4>Contact Us</h4>
      <p>📞 ‪+91 98765 43210‬</p>
      <p>📧 campusbite@gmail.com</p>
    </div>
    <div class="footer-column">
      <h4>Opening Hours</h4>
      <p>Mon - Fri: 9:00 AM - 9:00 PM</p>
      <p>Sat - Sun: 10:00 AM - 6:00 PM</p>
    </div>
  </footer>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('loginForm');
  const email = document.getElementById('email');
  const user_password = document.getElementById('user_password');
  const emailError = document.getElementById('emailError');
  const passwordError = document.getElementById('passwordError');

  form.addEventListener('submit', function (event) {
    emailError.textContent = '';
    passwordError.textContent = '';
    let isValid = true;

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
      emailError.textContent = 'Please enter a valid email address.';
      isValid = false;
    }
    if (user_password.value.length < 6) {
      passwordError.textContent = 'Password must be at least 6 characters.';
      isValid = false;
    }
    if (!isValid) event.preventDefault();
  });
});
</script>
</body>
</html>
