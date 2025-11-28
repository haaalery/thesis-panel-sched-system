<?php
// 1. Check if user is logged in
require_once '../src/includes/session-check.php';
// 2. Include database (not needed for this page, but good practice)
require_once '../src/db-config.php';
// 3. Include header
require_once '../src/includes/header.php';
?>

<h3>My Profile</h3>
<p>You are logged in as <strong><?php echo htmlspecialchars($user_name); ?></strong> (<?php echo htmlspecialchars($user_role); ?>).</p>

<hr>

<h4>Change Your Password</h4>

<?php
// Show status messages
if (isset($_GET['status']) && $_GET['status'] === 'pass_success') {
    echo '<div class="alert alert-success">Password changed successfully!</div>';
}
if (isset($_GET['error']) && $_GET['error'] === 'pass_wrong') {
    echo '<div class="alert alert-danger">Error: Your "Old Password" was incorrect.</div>';
}
if (isset($_GET['error']) && $_GET['error'] === 'pass_match') {
    echo '<div class="alert alert-danger">Error: New passwords do not match.</div>';
}
if (isset($_GET['error']) && $_GET['error'] === 'pass_empty') {
    echo '<div class="alert alert-danger">Error: Please fill out all fields.</div>';
}
?>

<form action="../src/logic/handle-change-password.php" method="POST" style="max-width: 500px;">
    
    <div class="form-group">
        <label for="old_password">Old Password</label>
        <input type="password" id="old_password" name="old_password" required>
    </div>
    
    <div class="form-group">
        <label for="new_password">New Password</label>
        <input type="password" id="new_password" name="new_password" required>
    </div>
    
    <div class="form-group">
        <label for="confirm_password">Confirm New Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
    </div>
    
    <button type="submit" class="btn">Change Password</button>

</form>

<?php
// 4. Include footer
require_once '../src/includes/footer.php';
?>