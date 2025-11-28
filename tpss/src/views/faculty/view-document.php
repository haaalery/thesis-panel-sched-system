<?php
/*
 * File: src/views/faculty/view-document.php
 * Description: Securely serves a thesis PDF for download.
 * This script is NOT included. It's accessed directly.
 */

// 1. Check if user is logged in (security)
require_once '../../includes/session-check.php';

// 2. Only faculty can access this
if ($user_role !== 'faculty') {
    die("Access Denied. You are not a faculty member.");
}

// 3. Get defense ID from URL
$defense_id = $_GET['defense_id'] ?? 0;
if (empty($defense_id)) {
    die("Error: No defense specified.");
}

// 4. Connect to database
require_once '../../db-config.php';

try {
    // 5. Security Check: 
    // Is this faculty member ACTUALLY on this defense panel?
    $sql_check = "SELECT 1 FROM panel_members WHERE defense_id = ? AND faculty_id = ?";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->execute([$defense_id, $user_id]);
    
    if ($stmt_check->fetchColumn() === false) {
        // This faculty member is NOT on this panel.
        die("Access Denied. You are not on this panel.");
    }

    // 6. Access Granted. Get the file path.
    $sql_file = "SELECT thesis_document_path FROM defenses WHERE id = ?";
    $stmt_file = $pdo->prepare($sql_file);
    $stmt_file->execute([$defense_id]);
    $file_name = $stmt_file->fetchColumn();

    if (empty($file_name)) {
        die("Error: The student has not uploaded a document.");
    }

    // 7. Define the secure file path
    // We go up three levels (../) from /src/views/faculty/ to the project root
    $file_path = __DIR__ . '/../../../uploads/' . $file_name;

    // 8. Check if file exists and serve it
    if (file_exists($file_path)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($file_name) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file_path));
        readfile($file_path);
        exit;
    } else {
        die("Error: File not found on server.");
    }

} catch (PDOException $e) {
    // error_log($e->getMessage());
    die("A database error occurred.");
}
?>