<?php
/*
 * File: src/logic/handle-reset-password.php
 * Description: Validates the token and updates the user's password.
 */

// 1. Include DB
require_once '../db-config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'] ?? '';
    $token = $_POST['token'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // 2. Validation
    if ($new_password !== $confirm_password) {
        header("Location: ../../public/reset-password.php?token=" . urlencode($token) . "&error=mismatch");
        exit;
    }
    
    try {
        // 3. Re-validate the token (check expiration)
        $sql_check = "SELECT email FROM password_resets WHERE token = ? AND email = ? AND expires > ?";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([$token, $email, time()]);
        
        if (!$stmt_check->fetch()) {
            // Token is invalid or expired
            header("Location: ../../public/reset-password.php?error=invalid_token");
            exit;
        }
        
        // 4. Token is valid. Update the user's password in the `users` table
        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $sql_update = "UPDATE users SET password = ? WHERE email = ?";
        $pdo->prepare($sql_update)->execute([$new_hashed_password, $email]);
        
        // 5. Delete the token from the `password_resets` table (CRITICAL)
        $sql_del = "DELETE FROM password_resets WHERE email = ?";
        $pdo->prepare($sql_del)->execute([$email]);
        
        // 6. Success! Redirect to the login page
        header("Location: ../../public/login.php?status=reset_success");
        exit;

    } catch (PDOException $e) {
        // error_log($e->getMessage());
        header("Location: ../../public/reset-password.php?token=" . urlencode($token) . "&error=dberror");
        exit;
    }
}
?>