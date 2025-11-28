<?php
// 1. Session check and DB connection
require_once '../src/includes/session-check.php';
require_once '../src/db-config.php';
// We include header AFTER $pdo is defined so the notification bell can use it
require_once '../src/includes/header.php';
?>

<h2>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h2>

<?php
// --- Show status messages ---
// ... (all your existing status/error messages) ...
?>

<hr>

<?php
// 4. PHP "Router": Load the correct view based on the user's role
switch ($user_role) {
    
    case 'student':
        // ... (student logic remains the same) ...
        echo "<h3>Student Dashboard</h3>";
        $checkStmt = $pdo->prepare("SELECT id FROM defenses WHERE student_id = ? AND (status = 'pending' OR status = 'scheduled')");
        $checkStmt->execute([$user_id]);
        if ($checkStmt->fetch()) {
            include '../src/views/student/view-status.php';
        } else {
            $pastStmt = $pdo->prepare("SELECT status FROM defenses WHERE student_id = ? ORDER BY id DESC LIMIT 1");
            $pastStmt->execute([$user_id]);
            $pastDefense = $pastStmt->fetch();
            if ($pastDefense) {
                echo '<p>Your last defense status was: <strong>' . htmlspecialchars(ucfirst($pastDefense['status'])) . '</strong></p>';
            }
            echo '<p>You may submit a new defense request.</p>';
            include '../src/views/student/form-request.php';
        }
        break;
    
    case 'faculty':
        // ... (faculty logic remains the same) ...
        echo "<h3>Faculty Dashboard</h3>";
        $faculty_view = $_GET['view'] ?? 'schedule';
        ?>
        <div style="margin-bottom: 1.5rem; border-bottom: 2px solid #eee; padding-bottom: 1rem;">
            <a href="dashboard.php?view=schedule" class="btn" style="background-color: <?php echo ($faculty_view == 'schedule') ? '#007bff' : '#6c757d'; ?>;">
                My Defense Schedule
            </a>
            <a href="dashboard.php?view=availability" class="btn" style="background-color: <?php echo ($faculty_view == 'availability') ? '#007bff' : '#6c757d'; ?>;">
                Set Availability
            </a>
        </div>
        <?php
        if ($faculty_view == 'availability') {
            include '../src/views/faculty/form-availability.php';
        } else {
            include '../src/views/faculty/view-schedule.php';
        }
        break;
    
    case 'admin':
        echo "<h3>Administrator Dashboard</h3>";
        
        // --- Admin Navigation Tabs ---
        $admin_view = $_GET['view'] ?? 'all'; // Default to 'all' defenses
        ?>
        <div style="margin-bottom: 1.5rem; border-bottom: 2px solid #eee; padding-bottom: 1rem;">
            <a href="dashboard.php?view=all" class="btn" style="background-color: <?php echo ($admin_view == 'all' || $admin_view == 'schedule') ? '#007bff' : '#6c757d'; ?>;">
                Manage Defenses
            </a>
            <a href="dashboard.php?view=rooms" class="btn" style="background-color: <?php echo ($admin_view == 'rooms') ? '#007bff' : '#6c757d'; ?>;">
                Manage Rooms
            </a>
            <a href="dashboard.php?view=users" class="btn" style_ ="background-color: <?php echo ($admin_view == 'users') ? '#007bff' : '#6c757d'; ?>;">
                Manage Users
            </a>
            <a href="dashboard.php?view=reports" class="btn" style="background-color: <?php echo ($admin_view == 'reports') ? '#007bff' : '#6c757d'; ?>;">
                View Reports
            </a>
        </div>
        <?php

        // --- Admin View Router ---
        if ($admin_view == 'schedule' && isset($_GET['defense_id'])) {
            include '../src/views/admin/form-schedule.php';
        } 
        else if ($admin_view == 'rooms') {
            include '../src/views/admin/manage-rooms.php';
        }
        else if ($admin_view == 'users') {
            include '../src/views/admin/manage-users.php';
        }
        // NEW REPORTS VIEW
        else if ($admin_view == 'reports') {
            include '../src/views/admin/view-reports.php';
        }
        else {
            // Default to 'all'
            include '../src/views/admin/view-all-defenses.php';
        }
        break;
        
    default:
        echo '<div class="alert alert-danger">Error: User role is not recognized.</div>';
        break;
}

require_once '../src/includes/footer.php';
?>