<?php
/*
 * File: src/logic/handle-defense-status.php
 * Description: Handles marking a defense as complete or cancelled.
 */

// 1. Security check and DB connection
require_once '../includes/session-check.php';
require_once '../db-config.php';

// 2. Only admins can access this
if ($user_role !== 'admin') {
    header("Location: ../../public/dashboard.php?error=unauthorized");
    exit;
}

// 3. Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $defense_id = $_POST['defense_id'] ?? 0;
    $action = $_POST['action'] ?? '';

    if (empty($defense_id) || empty($action)) {
        header("Location: ../../public/dashboard.php?error=missing_data");
        exit;
    }

    $new_status = '';
    $redirect_status = '';

    if ($action === 'complete') {
        $new_status = 'complete';
        $redirect_status = 'status=marked_complete';
    } elseif ($action === 'cancel') {
        $new_status = 'cancelled';
        $redirect_status = 'status=marked_cancelled';
    } else {
        header("Location: ../../public/dashboard.php?error=invalid_action");
        exit;
    }

    try {
        $sql = "UPDATE defenses SET status = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$new_status, $defense_id]);
        
        // TODO: You could send an email notification here as well.
        
        header("Location: ../../public/dashboard.php?" . $redirect_status);
        exit;

    } catch (PDOException $e) {
        // error_log($e->getMessage());
        header("Location: ../../public/dashboard.php?error=dberror");
        exit;
    }

} else {
    // Not a POST request
    header("Location: ../../public/dashboard.php");
    exit;
}
?>