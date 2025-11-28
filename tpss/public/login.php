<?php
// 1. Include the database connection BEFORE the header
require_once '../src/db-config.php';

// 2. Show the header
require_once '../src/includes/header.php';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php"); // Redirect to dashboard if already logged in
    exit;
}
?>

<div class="card shadow-sm p-4 auth-card">
    
    <h2 class="permanent-marker-font text-center text-primary-red mb-3">Login</h2>
    <p class="text-muted mb-4 text-center">Please enter your credentials.</p>

    <?php
    // --- All Bootstrap Alert Styles ---
    if (isset($_GET['status']) && $_GET['status'] === 'registered') {
        echo '<div class="alert alert-success">Registration successful! Please log in.</div>';
    }
    if (isset($_GET['error']) && $_GET['error'] === 'invalid') {
        echo '<div class="alert alert-danger">Invalid email or password.</div>';
    }
    if (isset($_GET['status']) && $_GET['status'] === 'loggedout') {
        echo '<div class="alert alert-success">You have been logged out.</div>';
    }
    if (isset($_GET['status']) && $_GET['status'] === 'reset_success') {
        echo '<div class="alert alert-success">Password reset successfully! Please log in.</div>';
    }
    ?>

    <form action="../src/logic/handle-login.php" method="POST">
        
        <div class="form-group mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>
        
        <div class="form-group mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="forgot-password.php">Forgot password?</a>
            <button type="submit" class="btn btn-primary">Login</button>
        </div>
        
    </form>
</div>

<?php
// Show the footer
require_once '../src/includes/footer.php';
?>