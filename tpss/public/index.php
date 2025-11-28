<?php
// Start the session to check if user is logged in
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// We will NOT include the main header.php
// This page is special and doesn't use the standard container.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Thesis Panel Scheduler</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; line-height: 1.6; background-color: #f4f7f6; margin: 0; }
        nav { background: #333; padding: 1rem; display: flex; justify-content: space-between; align-items: center; }
        nav .nav-left, nav .nav-right { display: flex; align-items: center; }
        nav a { color: white; text-decoration: none; padding: 0.5rem 1rem; }
        nav a:hover { background: #555; }
        .btn { background: #007bff; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        
        /* Custom styles for the landing page */
        .hero-container {
            max-width: 900px; 
            margin: 4rem auto; 
            padding: 3rem 2rem; 
            background: white; 
            border-radius: 8px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
    </style>
</head>
<body>
    <nav>
        <div class="nav-left">
            <a href="index.php">TPSS Home</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
            <?php endif; ?>
        </div>
        <div class="nav-right">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
    
    <div class="hero-container">
        
        <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Welcome to the Thesis Panel Scheduling System</h1>
        <p style="font-size: 1.2rem; color: #555;">
            This system automates the process of scheduling your thesis defense,
            connecting students, faculty, and administrators in one place.
        </p>
        <hr style="margin: 2rem 0;">

        <?php if (isset($_SESSION['user_id'])): ?>
            <h3>You are already logged in.</h3>
            <a href="dashboard.php" class="btn" style="font-size: 1.1rem; padding: 0.75rem 2rem;">
                Go to Your Dashboard
            </a>
        <?php else: ?>
            <h3>Get Started</h3>
            <p style="color: #555;">Please log in or register to continue.</p>
            <div style="margin-top: 1.5rem;">
                <a href="login.php" class="btn" style="font-size: 1.1rem; padding: 0.75rem 2rem; margin-right: 1rem;">
                    Login
                </a>
                <a href="register.php" class="btn" style="font-size: 1.1rem; padding: 0.75rem 2rem; background-color: #6c757d;">
                    Register
                </a>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>