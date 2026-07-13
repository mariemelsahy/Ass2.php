<?php
// Start or resume the session
session_start();

// Clear all session data
$_SESSION = [];

// Delete the session cookie if it exists
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy the session completely
session_destroy();

// Redirect to homepage
header('location:index.php');
exit();
?>
