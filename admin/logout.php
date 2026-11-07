<?php
session_start();

// Remove all session variables
$_SESSION = [];

// Destroy session
session_destroy();

// Go back to the admin login page
header("Location: ../index1.php");
exit();
?>
