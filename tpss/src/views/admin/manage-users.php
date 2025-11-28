<?php
/*
 * File: src/views/admin/manage-users.php
 * Description: Admin page to add and view users.
 *
 * This file is included by dashboard.php, so it has access to $pdo.
 */

// Fetch all users
try {
    $stmt = $pdo->query("SELECT id, name, email, role FROM users ORDER BY name ASC");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Error fetching user list.</div>';
    $users = [];
}
?>

<div style="display: flex; justify-content: space-between; gap: 2rem;">

    <div style="flex: 2;">
        <h3>All Users</h3>
        <style>
            table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
            th, td { padding: 0.75rem; border: 1px solid #ddd; text-align: left; }
            th { background-color: #f2f2f2; }
            tr:nth-child(even) { background-color: #f9f9f9; }
        </style>
        <div style="max-height: 500px; overflow-y: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="4">No users found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo ucfirst($user['role']); ?></td>
                                <td>
                                    <form action="../src/logic/handle-manage-users.php" method="POST" style="margin:0;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <button type-="submit" class="btn" style="background-color: #dc3545;" 
                                                <?php echo ($user['id'] == $user_id) ? 'disabled' : ''; // Admin can't delete themselves ?>
                                                onclick="return confirm('Are you sure? This is permanent.');">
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
    </div>

    <div style="flex: 1;">
        <h3>Create a New User</h3>
        <form action="../src/logic/handle-manage-users.php" method="POST">
            <input type="hidden" name="action" value="add">
            
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="student">Student</option>
                    <option value="faculty">Faculty</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            
            <button type="submit" class="btn">Create User</button>
        </form>
    </div>

</div>