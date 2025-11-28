<?php
// Start the session on every page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- NOTIFICATION LOGIC ---
$notification_count = 0;
$notifications = []; 
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin' && isset($pdo)) {
    try {
        $stmt_count = $pdo->query("SELECT COUNT(*) FROM defenses WHERE status = 'pending'");
        $notification_count = $stmt_count->fetchColumn();
        if ($notification_count > 0) {
            $sql_notif = "SELECT d.id, d.title, u.name AS student_name 
                          FROM defenses d JOIN users u ON d.student_id = u.id 
                          WHERE d.status = 'pending' ORDER BY d.created_at DESC LIMIT 5";
            $stmt_notif = $pdo->query($sql_notif); $notifications = $stmt_notif->fetchAll();
        }
    } catch (PDOException $e) { $notification_count = 0; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thesis Panel Scheduler</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid container-md">
            <a class="navbar-brand fw-bold" href="index.php">TPSS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php">Profile</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['user_role'] === 'admin'): ?>
                            <li class="nav-item dropdown dropdown-notifications">
                                <a class="nav-link notification-bell" href="#" id="notificationBell" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    &#128276; 
                                    <?php if ($notification_count > 0): ?>
                                        <span class="badge bg-danger badge-notifications"><?php echo $notification_count; ?></span>
                                    <?php endif; ?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationBell">
                                    <li><h6 class="dropdown-header">Pending Requests</h6></li>
                                    <?php if (empty($notifications)): ?>
                                        <li><span class="dropdown-item-text p-2">No pending requests</span></li>
                                    <?php else: ?>
                                        <?php foreach ($notifications as $notif): ?>
                                            <li>
                                                <a class="dropdown-item" href="dashboard.php?view=schedule&defense_id=<?php echo $notif['id']; ?>">
                                                    <strong><?php echo htmlspecialchars($notif['student_name']); ?></strong><br>
                                                    <span class="text-muted small"><?php echo htmlspecialchars(substr($notif['title'], 0, 30)); ?>...</span>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-center text-primary" href="dashboard.php?view=all">View all defenses</a></li>
                                </ul>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container py-4">