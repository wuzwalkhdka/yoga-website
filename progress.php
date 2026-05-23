<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit();
}

// Dummy progress data (you can later connect DB)
$progress = [
    ["date" => "2026-03-01", "session" => "Hatha Yoga", "duration" => 60],
    ["date" => "2026-03-05", "session" => "Vinyasa Flow", "duration" => 45],
    ["date" => "2026-03-10", "session" => "Meditation", "duration" => 30],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Progress - Yoga Studio</title>

<link rel="stylesheet" href="style_dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>

<div class="dashboard-container">

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">
        <h2>Yoga<span>Studio</span></h2>
    </div>

    <ul class="nav-links">
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
        <li><a href="manage_classes.php"><i class="fas fa-spa"></i> Yoga Sessions</a></li>
        <li><a href="schedule.php"><i class="fas fa-calendar-alt"></i> Schedule</a></li>
        <li><a href="progress.php" class="active"><i class="fas fa-chart-line"></i> Progress</a></li>
        <li><a href="nutrition.php"><i class="fas fa-leaf"></i> Wellness</a></li>
        <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">

<div class="header">
    <h1>Your Yoga Progress 🌿</h1>
    <p>Track your journey towards mindfulness and wellness</p>
</div>

<!-- Progress Table -->
<div class="dashboard-card">
    <h3>Session History</h3>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Session</th>
                <th>Duration (mins)</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($progress as $row): ?>
            <tr>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['session']; ?></td>
                <td><?php echo $row['duration']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Simple Progress Summary -->
<div class="stats-grid">

    <div class="stat-card">
        <i class="fas fa-spa"></i>
        <h3><?php echo count($progress); ?></h3>
        <p>Total Sessions</p>
    </div>

    <div class="stat-card">
        <i class="fas fa-clock"></i>
        <h3>
            <?php 
            $total = 0;
            foreach($progress as $p){ $total += $p['duration']; }
            echo $total;
            ?>
        </h3>
        <p>Total Minutes</p>
    </div>

</div>

</div>
</div>

</body>
</html>