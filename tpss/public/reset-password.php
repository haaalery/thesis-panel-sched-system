<?php
// Include header and database
require_once '../src/includes/header.php';
require_once '../src/db-config.php';

$token = $_GET['token'] ?? '';
$is_valid_token = false;

if (!empty($token)) {
    // Check if the token is valid and not expired
    try {
        $sql = "SELECT email FROM password_resets WHERE token = ? AND expires > ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$token, time()]);
        $reset_request = $stmt->fetch();
        
        if ($reset_request) {
            $is_valid_token = true;
            $email = $reset_request['email'];
        }
        
    } catch (PDOException $e) {
        // DB error
    }
}
?>

<h3>Reset Your Password</h3>

<?php
// Show status messages
if (isset($_GET['error']) && $_GET['error'] === 'mismatch') {
    echo '<div class="alert alert-danger">Error: The passwords do not match.</div>';
}
if (isset($_GET['error']) && $_GET['error'] === 'invalid_token') {
    echo '<div class="alert alert-danger">Error: This password reset link is invalid or has expired. Please request a new one.</div>';
}
?>

<?php if ($is_valid_token): ?>
    <p>Please enter your new password for <?php echo htmlspecialchars($email); ?>.</p>
    
    <form action="../src/logic/handle-reset-password.php" method="POST" style="max-width: 500px;">
        
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
        
        <div class="form-group">
            <label for="new_password">New Password</label>
            <input type="password" id="new_password" name="new_password" required>
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Confirm New Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        
        <button type="submit" class="btn">Reset Password</button>

    </form>

<?php else: ?>
    <div class="alert alert-danger">
        This password reset link is invalid or has expired. 
        Please <a href="forgot-password.php">request a new one</a>.
    </div>
<?php endif; ?>

<?php
// Include footer
require_once '../src/includes/footer.php';
?>