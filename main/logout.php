<?php
// Start the session
session_start();

// Destroy all session data (this logs out the user)
session_unset();
session_destroy();

// Redirect the user to the login page
header("Location: login.php");
exit;
?>
