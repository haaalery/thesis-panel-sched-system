<?php
/*
 * File: src/logic/handle-change-password.php
 * Description: Handles a user's request to change their password.
 */

// 1. Security check and DB connection
require_once '../includes/session-check.php'; // Gives us $user_id
require_once '../db-config.php';
require_once '../core/auth-functions.php'; // Gives us changePassword()

// 2. Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Get form data
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // 4. Validation
    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        header("Location: ../../public/profile.php?error=pass_empty");
        exit;
    }
    
    if ($new_password !== $confirm_password) {
        header("Location: ../../public/profile.php?error=pass_match");
        exit;
    }

    // 5. Try to change the password
    $success = changePassword($pdo, $user_id, $old_password, $new_password);

    // 6. Redirect
    if ($success) {
        header("Location: ../../public/profile.php?status=pass_success");
    } else {
        header("Location: ../../public/profile.php?error=pass_wrong");
    }
    exit;

} else {
    // Not a POST request
    header("Location: ../../public/dashboard.php");
    exit;
}
?>