<?php
// Start the session if it's not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user_id session variable is NOT set
if (!isset($_SESSION['user_id'])) {
    // User is not logged in.
    // Redirect them to the login page.
    header("Location: login.php?error=mustlogin");
    exit;
}

// If we reach this point, the user is logged in.
// We can "pre-load" their session data into variables for easy use.
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];
?>