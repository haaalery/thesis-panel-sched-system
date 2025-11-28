<?php
/*
 * File: src/views/admin/view-all-defenses.php
 * Description: Displays tables of active and past defenses.
 */

// Fetch all defenses and separate them
try {
    $sql = "SELECT 
                defenses.id, 
                defenses.title, 
                defenses.status, 
                defenses.scheduled_time, 
                users.name AS student_name,
                rooms.name AS room_name
            FROM defenses
            JOIN users ON defenses.student_id = users.id
            LEFT JOIN rooms ON defenses.room_id = rooms.id
            ORDER BY defenses.created_at DESC";
            
    $stmt = $pdo->query($sql);
    $all_defenses = $stmt->fetchAll();
    
    // Separate into active (pending/scheduled) and past (complete/cancelled)
    $active_defenses = [];
    $past_defenses = [];
    
    foreach ($all_defenses as $defense) {
        if ($defense['status'] == 'pending' || $defense['status'] == 'scheduled') {
            $active_defenses[] = $defense;
        } else {
            $past_defenses[] = $defense;
        }
    }
    
} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Error: Could not retrieve defense list.</div>';
    $active_defenses = [];
    $past_defenses = [];
}
?>

<style>
    table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
    th, td { padding: 0.75rem; border: 1px solid #ddd; text-align: left; }
    th { background-color: #f2f2f2; }
    tr:nth-child(even) { background-color: #f9f9f9; }
    .status-pending { color: #E69500; font-weight: bold; }
    .status-scheduled { color: green; font-weight: bold; }
    .status-complete { color: blue; }
    .status-cancelled { color: #dc3545; }
    .action-form { display: inline-block; margin: 2px 0; }
</style>

<h3>Active Defenses (Pending & Scheduled)</h3>
<table>
    <thead>
        <tr>
            <th>Student</th>
            <th>Title</th>
            <th>Status</th>
            <th>Scheduled On</th>
            <th>Room</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($active_defenses)): ?>
            <tr><td colspan="6">No active defense requests.</td></tr>
        <?php else: ?>
            <?php foreach ($active_defenses as $defense): ?>
                <tr>
                    <td><?php echo htmlspecialchars($defense['student_name']); ?></td>
                    <td><?php echo htmlspecialchars($defense['title']); ?></td>
                    <td><span class="status-<?php echo $defense['status']; ?>"><?php echo ucfirst($defense['status']); ?></span></td>
                    <td><?php echo $defense['scheduled_time'] ? (new DateTime($defense['scheduled_time']))->format('M j, Y @ g:i A') : '---'; ?></td>
                    <td><?php echo $defense['room_name'] ?? '---'; ?></td>
                    <td>
                        <?php if ($defense['status'] == 'pending'): ?>
                            <a href="dashboard.php?view=schedule&defense_id=<?php echo $defense['id']; ?>" class="btn">Schedule</a>
                        
                        <?php elseif ($defense['status'] == 'scheduled'): ?>
                            <form action="../src/logic/handle-defense-status.php" method="POST" class="action-form">
                                <input type="hidden" name="action" value="complete">
                                <input type="hidden" name="defense_id" value="<?php echo $defense['id']; ?>">
                                <button type="submit" class="btn" style="background: #28a745;">Complete</button>
                            </form>
                            <form action="../src/logic/handle-defense-status.php" method="POST" class="action-form">
                                <input type="hidden" name="action" value="cancel">
                                <input type="hidden" name="defense_id" value="<?php echo $defense['id']; ?>">
                                <button type="submit" class="btn" style="background: #dc3545;" onclick="return confirm('Are you sure?');">Cancel</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<hr style="margin-top: 2rem; margin-bottom: 2rem;">

<h3>Past Defenses (Completed & Cancelled)</h3>
<table>
    <thead>
        <tr>
            <th>Student</th>
            <th>Title</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($past_defenses)): ?>
            <tr><td colspan="4">No past defense records.</td></tr>
        <?php else: ?>
            <?php foreach ($past_defenses as $defense): ?>
                 <tr>
                    <td><?php echo htmlspecialchars($defense['student_name']); ?></td>
                    <td><?php echo htmlspecialchars($defense['title']); ?></td>
                    <td><span class="status-<?php echo $defense['status']; ?>"><?php echo ucfirst($defense['status']); ?></span></td>
                    <td><?php echo $defense['scheduled_time'] ? (new DateTime($defense['scheduled_time']))->format('M j, Y') : '---'; ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>