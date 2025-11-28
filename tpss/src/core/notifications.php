<?php
/*
 * File: src/core/notifications.php
 * Description: Handles sending all emails for the system.
 */

// 1. Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// 2. Load the PHPMailer files
require_once __DIR__ . '/../../vendor/PHPMailer.php';
require_once __DIR__ . '/../../vendor/SMTP.php';
require_once __DIR__ . '/../../vendor/Exception.php';

/**
 * Sends an email using PHPMailer with Gmail SMTP.
 *
 * @param string $to Email address to send to.
 * @param string $subject The subject of the email.
 * @param string $body The HTML body of the email.
 * @return bool True on success, false on failure.
 */
function sendEmail($to, $subject, $body) {
    
    // --- IMPORTANT: GMAIL/GOOGLE WORKSPACE SETUP ---
    // 1. Use your Gmail or Google Workspace email.
    // 2. You MUST generate an "App Password".
    //    Go to: myaccount.google.com -> Security -> 2-Step Verification
    //    Turn on 2-Step Verification, then go to "App Passwords"
    //    Generate a new password (select "Mail" and "Other (Custom Name)")
    //    Use the 16-character password it gives you.
    
    $gmail_user = 'ae202401346@wmsu.edu.ph';     // <-- REPLACE
    $gmail_app_pass = 'dwac ugrh fmft wtek';  // <-- REPLACE (with 16-char App Password)

    // ------------------------------------------------
    
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $gmail_user;
        $mail->Password   = $gmail_app_pass;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Use SSL
        $mail->Port       = 465; // SSL port

        // Recipients
        $mail->setFrom($gmail_user, 'TPSS');
        $mail->addAddress($to);
        $mail->addReplyTo($gmail_user, 'TPSS');

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags($body); // Plain text version

        $mail->send();
        return true;
        
    } catch (Exception $e) {
        // In production, you would log this error
        // error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
?>