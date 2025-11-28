<?php
/*
 * File: src/views/admin/manage-rooms.php
 * Description: Admin page to add, view, and delete rooms.
 *
 * This file is included by dashboard.php, so it has access to $pdo.
 */

// Fetch all rooms
try {
    $stmt = $pdo->query("SELECT id, name, capacity FROM rooms ORDER BY name ASC");
    $rooms = $stmt->fetchAll();
} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Error fetching rooms.</div>';
    $rooms = [];
}
?>

<div style="display: flex; justify-content: space-between; gap: 2rem;">

    <div style="flex: 2;">
        <h3>Existing Rooms</h3>
        <style>
            table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
            th, td { padding: 0.75rem; border: 1px solid #ddd; text-align: left; }
            th { background-color: #f2f2f2; }
            tr:nth-child(even) { background-color: #f9f9f9; }
        </style>
        <table>
            <thead>
                <tr>
                    <th>Room Name</th>
                    <th>Capacity</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rooms)): ?>
                    <tr><td colspan="3">No rooms created yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($rooms as $room): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($room['name']); ?></td>
                            <td><?php echo htmlspecialchars($room['capacity']); ?></td>
                            <td>
                                <form action="../src/logic/handle-manage-rooms.php" method="POST" style="margin:0;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
                                    <button type="submit" class="btn" style="background-color: #dc3545;" onclick="return confirm('Are you sure you want to delete this room?');">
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
        <h3>Add a New Room</h3>
        <form action="../src/logic/handle-manage-rooms.php" method="POST">
            <input type="hidden" name="action" value="add">
            
            <div class="form-group">
                <label for="name">Room Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="capacity">Capacity</label>
                <input type="number" id="capacity" name="capacity" value="10" required>
            </div>
            
            <button type="submit" class="btn">Add Room</button>
        </form>
    </div>

</div>