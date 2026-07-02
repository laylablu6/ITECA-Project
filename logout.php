<?php
// 1. Wake up the session tracking memory
session_start();

// 2. Erase all session memory variables
$_SESSION = array();

// 3. Completely destroy the active login session
session_destroy();

// 4. Send the user back to the login page cleanly
header("Location: login.php?msg=You have logged out safely.");
exit();
?>