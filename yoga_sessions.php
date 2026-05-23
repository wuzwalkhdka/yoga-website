<?php
session_start();

// Only allow logged-in members
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yoga Sessions - Yoga Studio</title>

    <link rel="stylesheet" href="style_dashboard.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="dashboard-container">

    <!-- ================= Sidebar ================= -->
    <div class="sidebar">
        <div class="logo">
            <h2>Yoga<span>Studio</span></h2>
        </div>

        <ul class="nav-links">
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="workouts.php" class="active"><i class="fas fa-spa"></i> Yoga Sessions</a></li>
            <li><a href="schedule.php"><i class="fas fa-calendar-alt"></i> Schedule</a></li>
            <li><a href="progress.php"><i class="fas fa-chart-line"></i> Progress</a></li>
            <li><a href="nutrition.php"><i class="fas fa-leaf"></i> Wellness</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- ================= Main Content ================= -->
    <div class="main-content">

        <div class="header">
            <h1>Your Yoga Sessions 🧘‍♀️</h1>
        </div>

        <!-- ================= Yoga Sessions ================= -->
        <div class="workouts-grid">

            <div class="workout-card">
                <h3>Hatha Yoga</h3>
                <p>Slow-paced yoga focusing on breathing and basic poses</p>
                <p><strong>Duration:</strong> 60 minutes</p>
                <p><strong>Level:</strong> Beginner</p>
                <a href="workout_progress.php?name=Hatha%20Yoga&duration=60" class="btn">Start Session</a>
            </div>

            <div class="workout-card">
                <h3>Vinyasa Flow</h3>
                <p>Dynamic flow connecting movement with breath</p>
                <p><strong>Duration:</strong> 45 minutes</p>
                <p><strong>Level:</strong> Intermediate</p>
                <a href="workout_progress.php?name=Vinyasa%20Flow&duration=45" class="btn">Start Session</a>
            </div>

            <div class="workout-card">
                <h3>Yin Yoga</h3>
                <p>Deep stretching and relaxation with longer holds</p>
                <p><strong>Duration:</strong> 40 minutes</p>
                <p><strong>Level:</strong> All Levels</p>
                <a href="workout_progress.php?name=Yin%20Yoga&duration=40" class="btn">Start Session</a>
            </div>

            <div class="workout-card">
                <h3>Power Yoga</h3>
                <p>Strength-building and energizing yoga practice</p>
                <p><strong>Duration:</strong> 50 minutes</p>
                <p><strong>Level:</strong> Advanced</p>
                <a href="workout_progress.php?name=Power%20Yoga&duration=50" class="btn">Start Session</a>
            </div>

        </div>

    </div>
</div>

</body>
</html>