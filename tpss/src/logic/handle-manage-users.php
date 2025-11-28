<?php
/*
 * File: src/logic/handle-manage-users.php
 * Description: Handles adding and deleting users by an admin.
 */

// 1. Security check and DB connection
require_once '../includes/session-check.php';
require_once '../db-config.php';
require_once '../core/auth-functions.php'; // We need registerUser()

// 2. Only admins can access this
if ($user_role !== 'admin') {
    header("Location: ../../public/dashboard.php?error=unauthorized");
    exit;
}

// 3. Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $action = $_POST['action'] ?? '';

    try {
        // --- ACTION: ADD a new user ---
        if ($action === 'add') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? '';
            
            // Validate role
            if (!in_array($role, ['student', 'faculty', 'admin'])) {
                header("Location: ../../public/dashboard.php?view=users&error=invalid_role");
                exit;
            }

            // Use the function we already built in auth-functions.php
            $success = registerUser($pdo, $email, $password, $name, $role);

            if ($success) {
                header("Location: ../../public/dashboard.php?view=users&status=user_added");
            } else {
                header("Location: ../../public/dashboard.php?view=users&error=email_exists");
            }
            exit;
        }
        
        // --- ACTION: DELETE a user ---
        if ($action === 'delete') {
            $user_id_to_delete = $_POST['user_id'] ?? 0;

            // Admin cannot delete themselves
            if ($user_id_to_delete == $user_id) {
                header("Location: ../../public/dashboard.php?view=users&error=self_delete");
                exit;
            }
            
            $sql = "DELETE FROM users WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user_id_to_delete]);
            
            header("Location: ../../public/dashboard.php?view=users&status=user_deleted");
            exit;
        }

    } catch (PDOException $e) {
        // error_log($e->getMessage());
        header("Location: ../../public/dashboard.php?view=users&error=dberror");
        exit;
    }
}

// Not a POST request
header("Location: ../../public/dashboard.php");
exit;
?>