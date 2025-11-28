<?php
// 1. Start the session
session_start();

// 2. Include necessary files
require_once '../db-config.php'; // Gives us $pdo
require_once '../core/auth-functions.php'; // Gives us registerUser()

// 3. Check if the form was submitted (security check)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 4. Get data from the form
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    // 5. Basic Validation
    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        // Redirect back with an error
        header("Location: ../../public/register.php?error=empty");
        exit;
    }
    
    // 6. Only allow 'student' or 'faculty' roles from this form
    if ($role !== 'student' && $role !== 'faculty') {
        // Someone is tampering with the form
        header("Location: ../../public/register.php?error=invalidrole");
        exit;
    }

    // 7. Try to register the user
    $registrationSuccess = registerUser($pdo, $email, $password, $name, $role);

    // 8. Redirect based on success or failure
    if ($registrationSuccess) {
        // Success! Send them to the login page with a message.
        header("Location: ../../public/login.php?status=registered");
        exit;
    } else {
        // Failure (likely a duplicate email)
        header("Location: ../../public/register.php?error=duplicate");
        exit;
    }

} else {
    // Not a POST request. Redirect to the homepage.
    header("Location: ../../public/index.php");
    exit;
}
?>