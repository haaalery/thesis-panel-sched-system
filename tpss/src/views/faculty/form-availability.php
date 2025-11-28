<?php
/*
 * File: src/views/faculty/form-availability.php
 * Description: Form for faculty to add/remove their available times.
 *
 * This file is included by dashboard.php, so it has $pdo and $user_id.
 */

// Fetch this faculty's current availability
try {
    $sql = "SELECT id, start_time, end_time 
            FROM faculty_availability 
            WHERE faculty_id = ? 
            ORDER BY start_time ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $availability = $stmt->fetchAll();
} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Error fetching availability.</div>';
    $availability = [];
}
?>

<div style="display: flex; justify-content: space-between; gap: 2rem;">

    <div style="flex: 2;">
        <h3>Your Current Availability</h3>
        <p>These are the time blocks you have marked as 'free' for defenses.</p>
        <table>
            <thead>
                <tr>
                    <th>From</th>
                    <th>To</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($availability)): ?>
                    <tr><td colspan="3">You have not set any availability.</td></tr>
                <?php else: ?>
                    <?php foreach ($availability as $slot): ?>
                        <tr>
                            <td>
                                <?php echo (new DateTime($slot['start_time']))->format('M j, Y - g:i A'); ?>
                            </td>
                            <td>
                                <?php echo (new DateTime($slot['end_time']))->format('M j, Y - g:i A'); ?>
                            </td>
                            <td>
                                <form action="../src/logic/handle-availability.php" method="POST" style="margin:0;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="slot_id" value="<?php echo $slot['id']; ?>">
                                    <button type="submit" class="btn" style="background-color: #dc3545;">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="flex: 1;">
        <h3>Add Free Time Block</h3>
        <form action="../src/logic/handle-availability.php" method="POST">
            <input type="hidden" name="action" value="add">
            
            <div class="form-group">
                <label for="start_time">Start Time</label>
                <input type="datetime-local" id="start_time" name="start_time" required>
            </div>
            
            <div class="form-group">
                <label for="end_time">End Time</label>
                <input type="datetime-local" id="end_time" name="end_time" required>
            </div>
            
            <button type="submit" class="btn">Add Free Time</button>
        </form>
    </div>

</div>