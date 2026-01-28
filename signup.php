<?php
session_start();
require "dbconn.php"; // Database connection

$message = '';

if (isset($_POST['submit'])) {
    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $email     = $_POST['email'];
    $user_password  = $_POST['user_password']; // plain-text
    $contactno = $_POST['contactno'];
    $role      = 'user'; // default for normal signup

    // Check if email already exists
    $check = $conn->prepare("SELECT * FROM signuptbl WHERE email=? LIMIT 1");
    if (!$check) {
        die("Prepare failed: " . $conn->error);
    }
    $check->bind_param("s", $email);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $message = "Email already exists!";
    } else {
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO signuptbl (firstname, lastname, email, user_password, contactno, role) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("ssssss", $firstname, $lastname, $email, $user_password, $contactno, $role);
        if ($stmt->execute()) {
            // Set session and redirect to menu page
            $_SESSION['id'] = $stmt->insert_id;
            $_SESSION['role'] = $role;
            $_SESSION['firstname'] = $firstname;
            $stmt->close();
            $check->close();
            $conn->close();
            header("Location: menu.php");
            exit;
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
    $check->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Signup Page</title>
  <link rel="stylesheet" href="homepage.css" />
  <link rel="stylesheet" href="signup.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet">
  

</head>
<body>

<?php include 'navbar.php'; ?>

<main>
  <div class="login-container">
    <h1>Welcome</h1>
 
    <?php if($message) echo "<p style='text-align:center;color:red;'>$message</p>"; ?>

    <form id="signupForm" action="" method="POST">
      <div class="input-group">
        <label for="firstname">First Name</label>
        <input type="text" id="firstname" name="firstname" placeholder="Enter your firstname" />
         <small class="error" id="firstnameError"></small>

      </div>

      <div class="input-group">
        <label for="lastname">Last Name</label>
        <input type="text" id="lastname" name="lastname" placeholder="Enter your lastname"/>
        <small class="error" id="lastnameError"></small>
      </div>

      <div class="input-group">
        <label for="email">Email ID</label>
        <input type="email" id="email" name="email" placeholder="Enter your email"/>
         <small class="error" id="emailError"></small>
      </div>

      <div class="input-group">
        <label for="user_password">Password</label>
        <input type="password" id="user_password" name="user_password" placeholder="Enter your password"/>
        <small class="error" id="passwordError"></small>
      </div>

      <div class="input-group">
        <label for="contactno">Contact No</label>
        <input type="tel" id="contactno" name="contactno" placeholder="Enter your contactno"/>
        <small class="error" id="contactError"></small>
      </div>

      <button type="submit" name="submit">SIGN UP</button>
      <p class="login-link">
        Already have an account? <a href="login.php">Login here</a>
      </p>
    </form>
  </div>
</main>


  <!-- Footer Section -->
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
  const form = document.getElementById('signupForm');
  const firstname = document.getElementById('firstname');
  const lastname = document.getElementById('lastname');
  const email = document.getElementById('email');
  const user_password = document.getElementById('user_password');
  const contactno = document.getElementById('contactno');

  const firstnameError = document.getElementById('firstnameError');
  const lastnameError = document.getElementById('lastnameError');
  const emailError = document.getElementById('emailError');
  const passwordError = document.getElementById('passwordError');
  const contactError = document.getElementById('contactError');

  form.addEventListener('submit', function (event) {
    let isValid = true;

    // Clear previous errors
    firstnameError.textContent = '';
    lastnameError.textContent = '';
    emailError.textContent = '';
    passwordError.textContent = '';
    contactError.textContent = '';

    // First name validation
    if (firstname.value.trim() === '') {
      firstnameError.textContent = 'First name is required.';
      isValid = false;
    }

    // Last name validation
    if (lastname.value.trim() === '') {
      lastnameError.textContent = 'Last name is required.';
      isValid = false;
    }
   
    // Email validation
    if (email.value.trim() === '') {
      emailError.textContent = 'Email is required.';
      isValid = false;
    } else if (!validateEmail(email.value.trim())) {
      emailError.textContent = 'Please enter a valid email address.';
      isValid = false;
    }
  
    // Password validation
    if (user_password.value.trim() === '') {
      passwordError.textContent = 'Password is required.';
      isValid = false;
    } else if (user_password.value.length < 6) {
      passwordError.textContent = 'Password must be at least 6 characters.';
      isValid = false;
    }

    // Contact number validation
    if (contactno.value.trim() === '') {
      contactError.textContent = 'Contact number is required.';
      isValid = false;
    } else if (!validateContact(contactno.value.trim())) {
      contactError.textContent = 'Please enter a valid 10-digit contact number.';
      isValid = false;
    }

    if (!isValid) {
      event.preventDefault(); // stop submission if validation fails
    }
  });

  function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
  }

  function validateContact(contactno) {
    const re = /^[0-9]{10}$/;
    return re.test(contactno);
  }
});
</script>



</body>
</html>
