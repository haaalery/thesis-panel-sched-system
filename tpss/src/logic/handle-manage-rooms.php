<?php
/*
 * File: src/logic/handle-manage-rooms.php
 * Description: Handles adding and deleting rooms.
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

    $action = $_POST['action'] ?? '';

    try {
        // --- ACTION: ADD a new room ---
        if ($action === 'add') {
            $name = $_POST['name'] ?? '';
            $capacity = $_POST['capacity'] ?? 10;

            if (empty($name)) {
                header("Location: ../../public/dashboard.php?view=rooms&error=empty_name");
                exit;
            }

            $sql = "INSERT INTO rooms (name, capacity) VALUES (?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $capacity]);
            
            header("Location: ../../public/dashboard.php?view=rooms&status=room_added");
            exit;
        }
        
        // --- ACTION: DELETE a room ---
        if ($action === 'delete') {
            $room_id = $_POST['room_id'] ?? 0;

            if (empty($room_id)) {
                header("Location: ../../public/dashboard.php?view=rooms&error=no_id");
                exit;
            }
            
            // Note: We should add a check here to see if the room is
            // currently scheduled. For now, we'll allow the delete.
            
            $sql = "DELETE FROM rooms WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$room_id]);
            
            header("Location: ../../public/dashboard.php?view=rooms&status=room_deleted");
            exit;
        }

    } catch (PDOException $e) {
        // error_log($e->getMessage());
        // Check for duplicate name error
        if ($e->getCode() == 23000) {
            header("Location: ../../public/dashboard.php?view=rooms&error=room_exists");
            exit;
        }
        header("Location: ../../public/dashboard.php?view=rooms&error=dberror");
        exit;
    }
}

// Not a POST request
header("Location: ../../public/dashboard.php");
exit;
?>  