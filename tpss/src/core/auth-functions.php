<?php
/*
 * File: src/core/auth-functions.php
 * Holds all core functions for user authentication.
 */

// --- registerUser function ---
function registerUser($pdo, $email, $password, $name, $role) {
    // ... (your existing registerUser code) ...
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (email, password, name, role) VALUES (?, ?, ?, ?)";
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email, $hashedPassword, $name, $role]);
        return true;
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { return false; }
        return false;
    }
}

// --- loginUser function ---
function loginUser($pdo, $email, $password) {
    // ... (your existing loginUser code) ...
    $sql = "SELECT * FROM users WHERE email = ?";
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        } else {
            return false;
        }
    } catch (PDOException $e) {
        return false;
    }
}


/**
 * Changes a user's password.
 *
 * @param PDO $pdo The database connection.
 * @param int $user_id The ID of the user.
 * @param string $old_password The user's current plain-text password.
 * @param string $new_password The new plain-text password.
 * @return bool True on success, false on failure (e.g., wrong old password).
 */
function changePassword($pdo, $user_id, $old_password, $new_password) {
    try {
        // 1. Get the user's current hashed password
        $sql_check = "SELECT password FROM users WHERE id = ?";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([$user_id]);
        $current_hash = $stmt_check->fetchColumn();

        // 2. Verify the old password is correct
        if (password_verify($old_password, $current_hash)) {
            // 3. Old password is correct. Hash and update the new one.
            $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            $sql_update = "UPDATE users SET password = ? WHERE id = ?";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->execute([$new_hashed_password, $user_id]);
            
            return true; // Success!
        } else {
            // Wrong old password
            return false;
        }
    } catch (PDOException $e) {
        // error_log($e->getMessage());
        return false;
    }
}
?>