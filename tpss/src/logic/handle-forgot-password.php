<?php
/*
 * File: src/logic/handle-forgot-password.php
 * Description: Generates a reset token and emails it to the user.
 */

// 1. Include DB and Email functions
require_once '../db-config.php';
require_once '../core/notifications.php'; // Gives us sendEmail()

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'] ?? '';

    try {
        // 2. Check if the email exists in the users table
        $sql_check = "SELECT id FROM users WHERE email = ?";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([$email]);
        $user = $stmt_check->fetch();

        if (!$user) {
            // Email not found, but we'll show a generic success message
            // This prevents "user enumeration" (hackers checking which emails are valid)
            header("Location: ../../public/forgot-password.php?status=sent");
            exit;
        }

        // 3. Email exists. Generate a secure token.
        $token = bin2hex(random_bytes(32)); // 64-character hex token
        
        // 4. Set an expiration time (e.g., 1 hour from now)
        $expires = time() + 3600; // 3600 seconds = 1 hour

        // 5. Save the token to the database
        // We delete any old tokens for this email first
        $sql_del = "DELETE FROM password_resets WHERE email = ?";
        $pdo->prepare($sql_del)->execute([$email]);
        
        $sql_ins = "INSERT INTO password_resets (email, token, expires) VALUES (?, ?, ?)";
        $pdo->prepare($sql_ins)->execute([$email, $token, $expires]);

        // 6. Send the email
        // Get the current domain
        $domain = $_SERVER['HTTP_HOST'];
        $reset_link = "http://" . $domain . "/tpss/public/reset-password.php?token=" . $token;
        
        $subject = "Password Reset Request for TPSS";
        $body = "
            <p>Someone (hopefully you) requested a password reset for your TPSS account.</p>
            <p>If this was you, click the link below to reset your password. This link is valid for 1 hour:</p>
            <p><a href='" . $reset_link . "'>" . $reset_link . "</a></p>
            <p>If you did not request this, you can safely ignore this email.</p>
        ";
        
        if (sendEmail($email, $subject, $body)) {
            header("Location: ../../public/forgot-password.php?status=sent");
        } else {
            header("Location: ../../public/forgot-password.php?error=email_failed");
        }
        exit;

    } catch (PDOException $e) {
        // error_log($e->getMessage());
        header("Location: ../../public/forgot-password.php?error=dberror");
        exit;
    }
}
?>