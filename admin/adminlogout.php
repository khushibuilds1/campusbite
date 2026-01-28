<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to homepage.php
header("Location: ../homepage.php");
exit;
?>