<?php
// 1. Start the session
// We need this to store the user's login state
session_start();

// 2. Include necessary files
require_once '../db-config.php'; // Gives us $pdo
require_once '../core/auth-functions.php'; // Gives us loginUser()

// 3. Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 4. Get data from the form
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // 5. Basic Validation
    if (empty($email) || empty($password)) {
        header("Location: ../../public/login.php?error=empty");
        exit;
    }

    // 6. Try to log in the user
    $user = loginUser($pdo, $email, $password);

    // 7. Check if login was successful
    if ($user) {
        // --- SUCCESS! ---
        // Store user data in the session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        
        // Regenerate session ID for security
        session_regenerate_id(true);

        // Redirect to the main dashboard
        header("Location: ../../public/dashboard.php");
        exit;
        
    } else {
        // --- FAILURE! ---
        // Redirect back to login with an error
        header("Location: ../../public/login.php?error=invalid");
        exit;
    }

} else {
    // Not a POST request. Redirect to the homepage.
    header("Location: ../../public/index.php");
    exit;
}
?>