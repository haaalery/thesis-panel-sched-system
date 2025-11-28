<?php
/*
 * File: src/logic/handle-defense-request.php
 * Description: Processes the new defense request from a student.
 */

// 1. Check if user is logged in (security) and get their info
require_once '../includes/session-check.php';

// 2. Only students can submit this form
if ($user_role !== 'student') {
    header("Location: ../../public/dashboard.php?error=unauthorized");
    exit;
}

// 3. Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 4. Include database connection
    require_once '../db-config.php';

    // 5. Get data from the form
    $student_id = $user_id; // From session-check.php
    $title = $_POST['title'] ?? '';
    $advisor_id = $_POST['advisor_id'] ?? '';
    $panelist_ids = $_POST['panelist_ids'] ?? []; // This is an array

    // 6. Basic Validation
    if (empty($title) || empty($advisor_id) || empty($panelist_ids)) {
        header("Location: ../../public/dashboard.php?error=emptyfields");
        exit;
    }
    
    // Security check: Ensure advisor is not in the panelist list
    if (in_array($advisor_id, $panelist_ids)) {
        header("Location: ../../public/dashboard.php?error=advisordupe");
        exit;
    }

    // 7. --- Use a Database Transaction ---
    // This ensures all queries succeed or fail together.
    try {
        $pdo->beginTransaction();

        // Query 1: Create the main defense record
        $sql1 = "INSERT INTO defenses (student_id, title, status) VALUES (?, ?, 'pending')";
        $stmt1 = $pdo->prepare($sql1);
        $stmt1->execute([$student_id, $title]);
        
        // Get the ID of the defense we just created
        $defense_id = $pdo->lastInsertId();

        // Query 2: Add the Advisor to the panel_members table
        $sql2 = "INSERT INTO panel_members (defense_id, faculty_id, role) VALUES (?, ?, 'advisor')";
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute([$defense_id, $advisor_id]);

        // Query 3: Add all other panelists
        $sql3 = "INSERT INTO panel_members (defense_id, faculty_id, role) VALUES (?, ?, 'panelist')";
        $stmt3 = $pdo->prepare($sql3);
        
        foreach ($panelist_ids as $panelist_id) {
            $stmt3->execute([$defense_id, $panelist_id]);
        }

        // If all queries worked, commit the changes
        $pdo->commit();
        
        // 8. Redirect to dashboard with success
        header("Location: ../../public/dashboard.php?status=request_success");
        exit;

    } catch (PDOException $e) {
        // Something went wrong. Roll back all changes.
        $pdo->rollBack();
        
        // In production, you would log this error
        // error_log($e->getMessage());
        
        // Redirect with a generic error
        header("Location: ../../public/dashboard.php?error=dberror");
        exit;
    }

} else {
    // Not a POST request.
    header("Location: ../../public/index.php");
    exit;
}
?>