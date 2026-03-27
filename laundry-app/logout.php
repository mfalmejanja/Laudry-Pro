<?php
session_start();
session_destroy(); // Ends the admin session
header("Location: login.php"); // Redirects to login page
exit();
?>