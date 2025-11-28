<?php
/*
 * File: src/views/admin/form-schedule.php
 * Description: The admin's form to set the date, time, and room for a defense.
 */

// 1. Get the defense ID from the URL
$defense_id = $_GET['defense_id'] ?? 0;
if ($defense_id == 0) { /* ... error ... */ }

// --- NEW ---
// 2. Include the scheduling logic
require_once __DIR__ . '/../../core/scheduling.php';

// 3. Fetch defense details, panel, and rooms (as before)
try {
    $sql = "SELECT defenses.title, users.name AS student_name 
            FROM defenses JOIN users ON defenses.student_id = users.id 
            WHERE defenses.id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$defense_id]);
    $defense = $stmt->fetch();

    $sql_panel = "SELECT users.name, panel_members.role 
                  FROM panel_members JOIN users ON panel_members.faculty_id = users.id 
                  WHERE panel_members.defense_id = ?";
    $stmt_panel = $pdo->prepare($sql_panel);
    $stmt_panel->execute([$defense_id]);
    $panel = $stmt_panel->fetchAll();
    
    $stmt_rooms = $pdo->query("SELECT id, name FROM rooms ORDER BY name");
    $rooms = $stmt_rooms->fetchAll();

} catch (PDOException $e) { /* ... error ... */ }

if (!$defense) { /* ... error ... */ }

// --- NEW: Call the function ---
$suggestions = findCommonSlots($pdo, $defense_id);

?>

<h3>Schedule Defense: <?php echo htmlspecialchars($defense['title']); ?></h3>
<hr>

<div style="display: flex; justify-content: space-between; gap: 2rem;">

    <div style="flex: 1;">
        <h4>✨ Suggested Slots</h4>
        <p>Based on faculty and room availability. Click a suggestion to auto-fill the form.</p>
        <div style="max-height: 400px; overflow-y: auto; border: 1px solid #eee; padding: 1rem;">
            <?php if (isset($suggestions['error'])): ?>
                <div class="alert alert-danger">Error finding slots: <?php echo $suggestions['error']; ?></div>
            <?php elseif (empty($suggestions)): ?>
                <p><strong>No common slots were found.</strong><br>This may be because not all faculty have set their availability, or their times conflict.</p>
            <?php else: ?>
                <?php foreach ($suggestions as $slot): ?>
                    <div style="border: 1px solid #007bff; border-radius: 4px; padding: 0.5rem; margin-bottom: 0.5rem; cursor: pointer;"
                         onclick="fillSchedule('<?php echo $slot['start_time']; ?>', '<?php echo $slot['room_id']; ?>')">
                        <strong><?php echo $slot['start_display']; ?></strong><br>
                        Room: <?php echo htmlspecialchars($slot['room_name']); ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div style="flex: 1;">
        <h4>Manual Schedule</h4>
        <form action="../src/logic/handle-schedule.php" method="POST" id="scheduleForm">
            <input type="hidden" name="defense_id" value="<?php echo $defense_id; ?>">
            
            <div class="form-group">
                <label for="scheduled_time">Date and Time</label>
                <input type="datetime-local" id="scheduled_time" name="scheduled_time" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="room_id">Room</label>
                <select id="room_id" name="room_id" class="form-control" required>
                    <option value="">-- Select a room --</option>
                    <?php foreach ($rooms as $room): ?>
                        <option value="<?php echo $room['id']; ?>">
                            <?php echo htmlspecialchars($room['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="btn">Confirm Schedule</button>
            <a href="dashboard.php" style="margin-left: 1rem;">Cancel</a>
        </form>
    </div>
</div>

<script>
    function fillSchedule(time, roomId) {
        document.getElementById('scheduled_time').value = time;
        document.getElementById('room_id').value = roomId;
    }
</script>