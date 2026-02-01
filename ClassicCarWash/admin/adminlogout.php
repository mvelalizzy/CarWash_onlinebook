<?php
session_start();        // start the session
session_unset();        // remove all session variables
session_destroy();      // destroy the session

// Redirect back to admin login
header("Location: adminlogin.php");
exit();
?>
