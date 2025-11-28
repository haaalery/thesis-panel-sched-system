<?php
/*
 * File: src/views/admin/view-reports.php
 * Description: Displays statistics and reports for the admin.
 *
 * This file is included by dashboard.php, so it has $pdo.
 */

try {
    // --- 1. Top-Level Stats ---
    $count_pending = $pdo->query("SELECT COUNT(*) FROM defenses WHERE status = 'pending'")->fetchColumn();
    $count_scheduled = $pdo->query("SELECT COUNT(*) FROM defenses WHERE status = 'scheduled'")->fetchColumn();
    $count_complete = $pdo->query("SELECT COUNT(*) FROM defenses WHERE status = 'complete'")->fetchColumn();
    $count_students = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
    $count_faculty = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'faculty'")->fetchColumn();

    // --- 2. Faculty Workload Report ---
    // Counts how many panels each faculty member is on
    $sql_workload = "SELECT u.name, COUNT(pm.faculty_id) AS panel_count
                     FROM panel_members pm
                     JOIN users u ON pm.faculty_id = u.id
                     GROUP BY pm.faculty_id
                     ORDER BY panel_count DESC";
    $workload_report = $pdo->query($sql_workload)->fetchAll();

    // --- 3. Room Utilization Report ---
    $sql_rooms = "SELECT r.name, COUNT(d.room_id) AS usage_count
                  FROM defenses d
                  JOIN rooms r ON d.room_id = r.id
                  WHERE d.status = 'complete' OR d.status = 'scheduled'
                  GROUP BY d.room_id
                  ORDER BY usage_count DESC";
    $room_report = $pdo->query($sql_rooms)->fetchAll();

} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Error generating reports.</div>';
    // error_log($e->getMessage());
    return;
}
?>

<style>
    .stat-container {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 2rem;
    }
    .stat-box {
        flex: 1;
        min-width: 150px;
        background: #f4f7f6;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 1.5rem;
        text-align: center;
    }
    .stat-box h3 {
        font-size: 2.5rem;
        margin: 0 0 0.5rem 0;
        color: #007bff;
    }
    .stat-box p {
        margin: 0;
        font-weight: bold;
        color: #555;
    }
    .report-table {
        flex: 1;
        min-width: 300px;
    }
</style>

<h3>System Statistics</h3>
<div class="stat-container">
    <div class="stat-box">
        <h3><?php echo $count_pending; ?></h3>
        <p>Pending Defenses</p>
    </div>
    <div class="stat-box">
        <h3><?php echo $count_scheduled; ?></h3>
        <p>Active Scheduled</p>
    </div>
    <div class="stat-box">
        <h3><?php echo $count_complete; ?></h3>
        <p>Completed Defenses</p>
    </div>
    <div class="stat-box">
        <h3><?php echo $count_students; ?></h3>
        <p>Total Students</p>
    </div>
    <div class="stat-box">
        <h3><?php echo $count_faculty; ?></h3>
        <p>Total Faculty</p>
    </div>
</div>

<hr>

<h3>Reports</h3>
<div style="display: flex; flex-wrap: wrap; gap: 2rem;">

    <div class="report-table">
        <h4>Faculty Panel Workload</h4>
        <table>
            <thead><tr><th>Faculty Name</th><th>Panel Count</th></tr></thead>
            <tbody>
                <?php foreach ($workload_report as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo $row['panel_count']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="report-table">
        <h4>Room Utilization</h4>
        <table>
            <thead><tr><th>Room Name</th><th>Times Used</th></tr></thead>
            <tbody>
                <?php foreach ($room_report as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo $row['usage_count']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>