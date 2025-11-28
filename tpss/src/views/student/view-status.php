<?php
/*
 * File: src/views/student/view-status.php
 */

// 1. Fetch the student's active defense
try {
    $sql = "SELECT 
                defenses.id, 
                defenses.title, 
                defenses.status, 
                defenses.scheduled_time, 
                rooms.name AS room_name,
                defenses.thesis_document_path
            FROM defenses 
            LEFT JOIN rooms ON defenses.room_id = rooms.id
            WHERE defenses.student_id = ? 
            AND (defenses.status = 'pending' OR defenses.status = 'scheduled')";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $defense = $stmt->fetch();

    if ($defense) {
        $defense_id = $defense['id'];
        $sql_panel = "SELECT users.name, panel_members.role 
                      FROM panel_members 
                      JOIN users ON panel_members.faculty_id = users.id 
                      WHERE panel_members.defense_id = ?
                      ORDER BY panel_members.role ASC";
                      
        $stmt_panel = $pdo->prepare($sql_panel);
        $stmt_panel->execute([$defense_id]);
        $panel = $stmt_panel->fetchAll();
    }
} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Error fetching defense details.</div>';
    $defense = false;
}

if (!$defense) {
    echo "<p>You do not have a defense request submitted.</p>";
    return;
}
?>

<style>
    /* ... (your existing status-card styles) ... */
</style>

<div class="status-card">
    <div class="status-header">
        <h3>Your Defense Status</h3>
    </div>
    <div class="status-body">
        <p><strong>Title:</strong> <?php echo htmlspecialchars($defense['title']); ?></p>
        <p><strong>Status:</strong> 
            <span style="font-weight: bold; color: <?php echo ($defense['status'] == 'scheduled') ? 'green' : '#E69500'; ?>;">
                <?php echo ucfirst($defense['status']); ?>
            </span>
        </p>

        <?php if ($defense['status'] == 'scheduled'): ?>
            <hr>
            <p><strong>Date & Time:</strong> 
                <?php 
                    $date = new DateTime($defense['scheduled_time']);
                    echo $date->format('F j, Y \a\t g:i A'); 
                ?>
            </p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($defense['room_name']); ?></p>
        <?php endif; ?>

        <hr>
        <h4>Your Panel:</h4>
        <ul>
            <?php foreach ($panel as $member): ?>
                <li>
                    <?php echo htmlspecialchars($member['name']); ?>
                    (<?php echo ucfirst($member['role']); ?>)
                </li>
            <?php endforeach; ?>
        </ul>
        
        <hr>
        <h4>Thesis Document:</h4>
        <?php if (empty($defense['thesis_document_path'])): ?>
            <?php 
            // Include the upload form
            include 'form-upload.php'; 
            ?>
        <?php else: ?>
            <p style="color: green; font-weight: bold;">Your document has been uploaded successfully.</p>
        <?php endif; ?>
    </div>
</div>