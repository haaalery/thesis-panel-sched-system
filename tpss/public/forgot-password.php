<?php
// We don't need a session, but we need the header
require_once '../src/includes/header.php';
?>

<h3>Forgot Your Password?</h3>
<p>Enter your email address below, and we will send you a link to reset your password.</p>

<?php
// Show status messages
if (isset($_GET['status']) && $_GET['status'] === 'sent') {
    echo '<div class="alert alert-success">Password reset link has been sent to your email. Please check your inbox (and spam folder).</div>';
}
if (isset($_GET['error']) && $_GET['error'] === 'email_not_found') {
    echo '<div class="alert alert-danger">Error: No account was found with that email address.</div>';
}
if (isset($_GET['error']) && $_GET['error'] === 'email_failed') {
    echo '<div class="alert alert-danger">Error: Could not send email. Please try again later.</div>';
}
?>

<form action="../src/logic/handle-forgot-password.php" method="POST" style="max-width: 500px;">
    
    <div class="form-group">
        <label for="email">Your Email Address</label>
        <input type="email" id="email" name="email" required>
    </div>
    
    <button type="submit" class="btn">Send Reset Link</button>

</form>

<?php
// Include footer
require_once '../src/includes/footer.php';
?>