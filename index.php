<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit();
}

include 'db.php';

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Yoga Stats
$yogaStats = [
    'sessions' => 12,
    'meditation_days' => 5,
    'progress' => 8
];

// Upcoming Yoga Sessions
$upcomingClasses = [
    ['name' => 'Morning Hatha Yoga', 'time' => 'Today, 6:00 AM', 'instructor' => 'Anita'],
    ['name' => 'Vinyasa Flow', 'time' => 'Tomorrow, 7:00 AM', 'instructor' => 'Rahul'],
    ['name' => 'Evening Meditation', 'time' => 'Wednesday, 6:00 PM', 'instructor' => 'Meera']
];

// Progress Data
$progressData = [
    'flexibility' => [2, 3, 4, 5, 6, 7],
    'balance' => [1, 2, 3, 4, 5, 6],
    'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard - Yoga Studio</title>

<link rel="stylesheet" href="style_dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="dashboard-container">

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">
        <h2>Yoga<span>Studio</span></h2>
    </div>

    <ul class="nav-links">
        <li><a href="index.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
        <li><a href="manage_classes.php"><i class="fas fa-spa"></i> Yoga Sessions</a></li>
        <li><a href="schedule.php"><i class="fas fa-calendar-alt"></i> Schedule</a></li>
        <li><a href="manage_bookings.php"><i class="fas fa-list"></i> My Bookings</a></li>
        <li><a href="progress.php"><i class="fas fa-chart-line"></i> Progress</a></li>
        <li><a href="nutrition.php"><i class="fas fa-leaf"></i> Wellness</a></li>
        <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">

<div class="header">
    <div class="user-info">
        <div class="user-avatar">
            <?php echo strtoupper(substr($user['fullname'], 0, 1)); ?>
        </div>
        <div>
            <h3><?php echo htmlspecialchars($user['fullname']); ?></h3>
            <p>Member since <?php echo date('M Y', strtotime($user['created_at'] ?? 'now')); ?></p>
        </div>
    </div>

    <div class="date-display">
        <h2><?php echo date('l, F j'); ?></h2>
        <p><?php echo date('g:i A'); ?></p>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid">

<div class="stat-card">
    <i class="fas fa-spa"></i>
    <h3><?php echo $yogaStats['sessions']; ?></h3>
    <p>Yoga Sessions Completed</p>
</div>

<div class="stat-card">
    <i class="fas fa-leaf"></i>
    <h3><?php echo $yogaStats['meditation_days']; ?> days</h3>
    <p>Meditation Streak</p>
</div>

<div class="stat-card">
    <i class="fas fa-heart"></i>
    <h3><?php echo $yogaStats['progress']; ?></h3>
    <p>Wellness Progress</p>
</div>

</div>

<!-- Dashboard Grid -->
<div class="dashboard-grid">

<!-- Profile -->
<div class="dashboard-card">
<h3>Your Profile</h3>

<p><strong>Name:</strong> <?php echo htmlspecialchars($user['fullname']); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
<p><strong>Plan:</strong> <?php echo htmlspecialchars(ucfirst($user['plan'])); ?></p>
<p><strong>Goals:</strong> <?php echo htmlspecialchars($user['goals']); ?></p>

<a href="profile.php" class="btn">Edit Profile</a>
</div>

<!-- Progress Chart -->
<div class="dashboard-card">
<h3>Your Wellness Progress</h3>
<canvas id="progressChart"></canvas>
</div>

<!-- Upcoming Sessions -->
<div class="dashboard-card">
<h3>Upcoming Yoga Sessions</h3>

<ul>
<?php foreach($upcomingClasses as $class): ?>
<li>
<?php echo $class['name']; ?> - <?php echo $class['time']; ?>
</li>
<?php endforeach; ?>
</ul>

<a href="schedule.php" class="btn">View Schedule</a>
</div>

<!-- Quick Actions -->
<div class="dashboard-card">
<h3>Quick Actions</h3>

<a href="manage_classes.php" class="btn">Book Session</a>
<a href="nutrition.php" class="btn">Log Wellness</a>
<a href="progress.php" class="btn">Update Progress</a>

</div>

</div>

</div>
</div>

<script>
const ctx = document.getElementById('progressChart').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($progressData['labels']); ?>,
        datasets: [
            {
                label: 'Flexibility',
                data: <?php echo json_encode($progressData['flexibility']); ?>,
                borderColor: '#2ecc71',
                tension: 0.3
            },
            {
                label: 'Balance',
                data: <?php echo json_encode($progressData['balance']); ?>,
                borderColor: '#3498db',
                tension: 0.3
            }
        ]
    }
});
</script>

</body>
</html>