<?php
/*
 * File: src/logic/handle-schedule.php
 * Description: Updates the defense record and SENDS NOTIFICATIONS.
 */

require_once '../includes/session-check.php';
if ($user_role !== 'admin') { /* ... unauthorized ... */ }
require_once '../db-config.php';
// --- NEW: Include the notification functions ---
require_once '../core/notifications.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $defense_id = $_POST['defense_id'] ?? 0;
    $scheduled_time = $_POST['scheduled_time'] ?? '';
    $room_id = $_POST['room_id'] ?? 0;

    if (empty($defense_id) || empty($scheduled_time) || empty($room_id)) {
        header("Location: ../../public/dashboard.php?error=emptyfields");
        exit;
    }

    try {
        // 1. Update the database (same as before)
        $sql = "UPDATE defenses SET status = 'scheduled', scheduled_time = ?, room_id = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$scheduled_time, $room_id, $defense_id]);
        
        // 2. --- NEW: Send Notifications ---
        
        // Get details for the email
        $sql_details = "SELECT 
                            d.title, 
                            d.scheduled_time,
                            r.name AS room_name,
                            s.email AS student_email,
                            s.name AS student_name
                        FROM defenses d
                        JOIN users s ON d.student_id = s.id
                        JOIN rooms r ON d.room_id = r.id
                        WHERE d.id = ?";
        $stmt_details = $pdo->prepare($sql_details);
        $stmt_details->execute([$defense_id]);
        $details = $stmt_details->fetch();
        
        $date = new DateTime($details['scheduled_time']);
        $formatted_time = $date->format('F j, Y \a\t g:i A');

        // 3. Email the Student
        $subject_student = "Your Thesis Defense has been Scheduled!";
        $body_student = "
            <p>Dear " . htmlspecialchars($details['student_name']) . ",</p>
            <p>Your thesis defense, '" . htmlspecialchars($details['title']) . "', has been scheduled:</p>
            <ul>
                <li><strong>Date & Time:</strong> " . $formatted_time . "</li>
                <li><strong>Location:</strong> " . htmlspecialchars($details['room_name']) . "</li>
            </ul>
            <p>Please log in to the TPSS portal for more details.</p>
        ";
        sendEmail($details['student_email'], $subject_student, $body_student);

        // 4. Get and Email all Panel Members
        $sql_panel = "SELECT email, name FROM users 
                      JOIN panel_members ON users.id = panel_members.faculty_id 
                      WHERE panel_members.defense_id = ?";
        $stmt_panel = $pdo->prepare($sql_panel);
        $stmt_panel->execute([$defense_id]);
        $panel_members = $stmt_panel->fetchAll();

        foreach ($panel_members as $member) {
            $subject_panel = "Thesis Defense Invitation: " . htmlspecialchars($details['title']);
            $body_panel = "
                <p>Dear " . htmlspecialchars($member['name']) . ",</p>
                <p>You are invited to the thesis defense for <strong>" . htmlspecialchars($details['student_name']) . "</strong> ('" . htmlspecialchars($details['title']) . "').</p>
                <p>The defense has been scheduled for:</p>
                <ul>
                    <li><strong>Date & Time:</strong> " . $formatted_time . "</li>
                    <li><strong>Location:</strong> " . htmlspecialchars($details['room_name']) . "</li>
                </ul>
                <p>Please log in to the TPSS portal to confirm your attendance and review the document.</p>
            ";
            sendEmail($member['email'], $subject_panel, $body_panel);
        }

        // 5. Redirect to dashboard with success
        header("Location: ../../public/dashboard.php?status=scheduled");
        exit;

    } catch (PDOException $e) {
        // ... (error handling) ...
        header("Location: ../../public/dashboard.php?error=dberror");
        exit;
    }
}
?>