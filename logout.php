<?php
// Start the session
session_start();

// Destroy the session (including CSRF token)
session_destroy();

// Redirect to index.php (new token will be generated there)
header("Location: index.php");
exit;
?>
