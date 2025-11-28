<?php
/*
 * File: src/views/faculty/view-schedule.php
 * Description: Displays a table of all defenses a faculty member is on.
 *
 * This file is included by dashboard.php, so it has access to:
 * - $pdo (database connection)
 * - $user_id (current faculty's ID)
 */

// Fetch all defenses this faculty member is part of
try {
    $sql = "SELECT 
                d.id, 
                d.title, 
                d.status, 
                d.scheduled_time, 
                u.name AS student_name,
                r.name AS room_name,
                pm.role AS faculty_role,
                d.thesis_document_path
            FROM panel_members AS pm
            JOIN defenses AS d ON pm.defense_id = d.id
            JOIN users AS u ON d.student_id = u.id
            LEFT JOIN rooms AS r ON d.room_id = r.id
            WHERE pm.faculty_id = ? 
            ORDER BY d.scheduled_time DESC, d.created_at DESC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $my_defenses = $stmt->fetchAll();
    
} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Error: Could not retrieve your defense schedule.</div>';
    // error_log($e->getMessage());
    $my_defenses = [];
}
?>

<h3>Your Defense Schedule</h3>
<p>This table shows all defenses you are assigned to as an advisor or panelist.</p>

<style>
    table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
    th, td { padding: 0.75rem; border: 1px solid #ddd; text-align: left; }
    th { background-color: #f2f2f2; }
    tr:nth-child(even) { background-color: #f9f9f9; }
</style>

<table>
    <thead>
        <tr>
            <th>Student</th>
            <th>Title</th>
            <th>Your Role</th>
            <th>Status</th>
            <th>Date & Time</th>
            <th>Room</th>
            <th>Document</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($my_defenses)): ?>
            <tr>
                <td colspan="7">You are not assigned to any defense panels yet.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($my_defenses as $defense): ?>
                <tr>
                    <td><?php echo htmlspecialchars($defense['student_name']); ?></td>
                    <td><?php echo htmlspecialchars($defense['title']); ?></td>
                    <td><?php echo ucfirst($defense['faculty_role']); ?></td>
                    <td><?php echo ucfirst($defense['status']); ?></td>
                    <td>
                        <?php 
                        if ($defense['scheduled_time']) {
                            $date = new DateTime($defense['scheduled_time']);
                            echo $date->format('M j, Y @ g:i A');
                        } else {
                            echo '---';
                        }
                        ?>
                    </td>
                    <td><?php echo htmlspecialchars($defense['room_name'] ?? '---'); ?></td>
                    <td>
                        <?php if (!empty($defense['thesis_document_path'])): ?>
                            <a href="../src/views/faculty/view-document.php?defense_id=<?php echo $defense['id']; ?>" class="btn" target="_blank">
                                Download
                            </a>
                        <?php else: ?>
                            <span>Not uploaded</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>