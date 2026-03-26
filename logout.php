<?php
session_start(); // Find the current session
session_destroy(); // Destroy all session data (log the user out)
header("Location: index.php"); // Send them back to the login page
exit();
?>