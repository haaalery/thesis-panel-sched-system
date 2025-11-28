<?php
// 1. Include the database connection BEFORE the header
require_once '../src/db-config.php';
// 2. Show the header
require_once '../src/includes/header.php';
?>

<div class="card shadow-sm p-4 auth-card">
    
    <h2 class="permanent-marker-font text-center text-primary-red mb-3">Register Account</h2>
    <p class="text-muted mb-4 text-center">Create a new account to get started.</p>

    <?php
    // --- All Bootstrap Alert Styles ---
    if (isset($_GET['error']) && $_GET['error'] === 'duplicate') {
        echo '<div class="alert alert-danger">That email address is already taken.</div>';
    }
    if (isset($_GET['error']) && $_GET['error'] === 'empty') {
        echo '<div class="alert alert-danger">Please fill out all fields.</div>';
    }
    ?>

    <form action="../src/logic/handle-register.php" method="POST">
        
        <div class="form-group mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" id="name" name="name" class="form-control" required>
        </div>
        
        <div class="form-group mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>
        
        <div class="form-group mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        
        <div class="form-group mb-3">
            <label for="role" class="form-label">I am a:</label>
            <select id="role" name="role" class="form-select">
                <option value="student">Student</option>
                <option value="faculty">Faculty</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary w-100 mt-2">Register</button>
    
    </form>
</div>

<?php
// Show the footer
require_once '../src/includes/footer.php';
?>