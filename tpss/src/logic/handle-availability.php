<?php
/*
 * File: src/logic/handle-availability.php
 * Description: Handles adding/deleting faculty availability.
 */

// 1. Security check and DB connection
require_once '../includes/session-check.php';
require_once '../db-config.php';

// 2. Only faculty can access this
if ($user_role !== 'faculty') {
    header("Location: ../../public/dashboard.php?error=unauthorized");
    exit;
}

// 3. Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $action = $_POST['action'] ?? '';

    try {
        // --- ACTION: ADD a new time slot ---
        if ($action === 'add') {
            $start_time = $_POST['start_time'] ?? '';
            $end_time = $_POST['end_time'] ?? '';

            if (empty($start_time) || empty($end_time)) {
                header("Location: ../../public/dashboard.php?view=availability&error=empty_time");
                exit;
            }
            
            // Basic validation
            if (strtotime($end_time) <= strtotime($start_time)) {
                header("Location: ../../public/dashboard.php?view=availability&error=time_invalid");
                exit;
            }

            $sql = "INSERT INTO faculty_availability (faculty_id, start_time, end_time) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user_id, $start_time, $end_time]);
            
            header("Location: ../../public/dashboard.php?view=availability&status=time_added");
            exit;
        }
        
        // --- ACTION: DELETE a time slot ---
        if ($action === 'delete') {
            $slot_id = $_POST['slot_id'] ?? 0;

            if (empty($slot_id)) {
                header("Location: ../../public/dashboard.php?view=availability&error=no_id");
                exit;
            }
            
            // Delete the slot, but ONLY if it belongs to this user (security)
            $sql = "DELETE FROM faculty_availability WHERE id = ? AND faculty_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$slot_id, $user_id]);
            
            header("Location: ../../public/dashboard.php?view=availability&status=time_deleted");
            exit;
        }

    } catch (PDOException $e) {
        // error_log($e->getMessage());
        header("Location: ../../public/dashboard.php?view=availability&error=dberror");
        exit;
    }
}

// Not a POST request
header("Location: ../../public/dashboard.php");
exit;
?>