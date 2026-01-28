<?php
session_start();
require "dbconn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $email     = $_POST['email'];
    $message   = $_POST['message'];

    // WARNING: This is less secure
    $sql = "INSERT INTO contacttbls (firstname, lastname, email, message) 
            VALUES ('$firstname', '$lastname', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        $success = "✅ Your message has been sent successfully!";
    } else {
        $error = "❌ Error: " . $conn->error;
    }

    $conn->close();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Page</title>
  <link rel="stylesheet" href="homepage.css" />
  <link rel="stylesheet" href="contact.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet">
</head>
<body>

  <?php include 'navbar.php'; ?>

  <!-- Contact container -->
  <main>
    <div class="login-container">
      <?php if(!empty($success)) { echo "<p class='success'>$success</p>"; } ?>
<?php if(!empty($error)) { echo "<p class='error'>$error</p>"; } ?>  
    
      <h1>Contact Us</h1>
      <form id="contactForm" method="POST" action="">
        
       
       
        <div class="input-group">
          <label for="firstname">First Name</label>
          <input type="text" id="firstname" name="firstname" placeholder="Enter your first name" />
          <small class="error" id="firstnameError"></small>
        </div>
        <div class="input-group">
          <label for="lastname">Last Name</label>
          <input type="text" id="lastname" name="lastname" placeholder="Enter your last name" />
          <small class="error" id="lastnameError"></small>
        </div>
        <div class="input-group">
          <label for="email">Email ID</label>
          <input type="email" id="email" name="email" placeholder="Enter your email" />
          <small class="error" id="emailError"></small>
        </div>
        <div class="input-group">
          <label for="message">Message</label>
          <textarea id="message" name="message" placeholder="Write your message here..." rows="4"></textarea>
          <small class="error" id="messageError"></small>
        </div>
        <button type="submit" id="contactButton" name="submit">SEND MESSAGE</button>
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
  const form = document.getElementById('contactForm');

  const firstname = document.getElementById('firstname');
  const lastname = document.getElementById('lastname');
  const email = document.getElementById('email');
  const message = document.getElementById('message');

  const firstnameError = document.getElementById('firstnameError');
  const lastnameError = document.getElementById('lastnameError');
  const emailError = document.getElementById('emailError');
  const messageError = document.getElementById('messageError');

  form.addEventListener('submit', function (event) {
    let isValid = true;

    // Clear previous errors
    firstnameError.textContent = '';
    lastnameError.textContent = '';
    emailError.textContent = '';
    messageError.textContent = '';

    if (firstname.value.trim() === '') {
      firstnameError.textContent = 'First name is required.';
      isValid = false;
    }

    if (lastname.value.trim() === '') {
      lastnameError.textContent = 'Last name is required.';
      isValid = false;
    }

    if (email.value.trim() === '') {
      emailError.textContent = 'Email is required.';
      isValid = false;
    } else if (!validateEmail(email.value.trim())) {
      emailError.textContent = 'Please enter a valid email address.';
      isValid = false;
    }

    if (message.value.trim().length < 10) {
      messageError.textContent = 'Message must be at least 10 characters.';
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
});
</script>

</body>
</html>
