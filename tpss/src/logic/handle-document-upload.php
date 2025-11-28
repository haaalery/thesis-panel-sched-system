<?php
/*
 * File: src/logic/handle-document-upload.php
 * Description: Handles the student's thesis PDF upload.
 */

// 1. Check if user is logged in (security)
require_once '../includes/session-check.php';

// 2. Only students can use this
if ($user_role !== 'student') {
    header("Location: ../../public/dashboard.php?error=unauthorized");
    exit;
}

// 3. Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 4. Check for file upload
    if (isset($_FILES['thesis_document']) && $_FILES['thesis_document']['error'] == 0) {
        
        $defense_id = $_POST['defense_id'] ?? 0;
        
        // --- File Validation ---
        $file = $_FILES['thesis_document'];
        $max_size = 10 * 1024 * 1024; // 10 MB
        $allowed_types = ['application/pdf'];
        
        // Check 1: File size
        if ($file['size'] > $max_size) {
            header("Location: ../../public/dashboard.php?error=file_size");
            exit;
        }
        
        // Check 2: File type
        if (!in_array($file['type'], $allowed_types)) {
            header("Location: ../../public/dashboard.php?error=file_type");
            exit;
        }

        // --- File Processing ---
        
        // 5. Define the secure upload directory (OUTSIDE public)
        // We go up two levels (../) from /src/logic/ to the project root, then into /uploads/
        $upload_dir = __DIR__ . '/../../uploads/';
        
        // 6. Create a unique filename
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $unique_name = "user_" . $user_id . "_defense_" . $defense_id . "_" . uniqid() . "." . $file_extension;
        $destination_path = $upload_dir . $unique_name;

        // 7. Try to move the file
        if (move_uploaded_file($file['tmp_name'], $destination_path)) {
            
            // 8. --- Success! Update the database ---
            require_once '../db-config.php';
            
            try {
                $sql = "UPDATE defenses SET thesis_document_path = ? WHERE id = ? AND student_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$unique_name, $defense_id, $user_id]);
                
                header("Location: ../../public/dashboard.php?status=upload_success");
                exit;
                
            } catch (PDOException $e) {
                // error_log($e->getMessage());
                header("Location: ../../public/dashboard.php?error=dberror");
                exit;
            }
            
        } else {
            // File move error (check folder permissions)
            header("Location: ../../public/dashboard.php?error=file_move");
            exit;
        }

    } else {
        // No file uploaded or other upload error
        header("Location: ../../public/dashboard.php?error=file_missing");
        exit;
    }
    
} else {
    // Not a POST request
    header("Location: ../../public/index.php");
    exit;
}
?>