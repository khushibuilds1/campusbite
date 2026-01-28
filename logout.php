<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Set a flag to clear cart on next page load
// Redirect to homepage
header("Location: homepage.php?logout=1");
exit;
?>

