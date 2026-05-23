<?php
session_start();

// Only members can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit();
}

// Yoga Schedule
$schedule = [
    ['day' => 'Monday', 'classes' => [
        ['name' => 'Hatha Yoga', 'time' => '6:00 AM', 'instructor' => 'Anita'],
        ['name' => 'Evening Meditation', 'time' => '5:30 PM', 'instructor' => 'Rahul']
    ]],
    ['day' => 'Tuesday', 'classes' => [
        ['name' => 'Vinyasa Flow', 'time' => '7:00 AM', 'instructor' => 'Priya'],
        ['name' => 'Yin Yoga', 'time' => '6:00 PM', 'instructor' => 'Neha']
    ]],
    ['day' => 'Wednesday', 'classes' => [
        ['name' => 'Power Yoga', 'time' => '6:30 AM', 'instructor' => 'Arjun'],
        ['name' => 'Breathing Practice', 'time' => '5:00 PM', 'instructor' => 'Meera']
    ]],
    ['day' => 'Thursday', 'classes' => [
        ['name' => 'Vinyasa Flow', 'time' => '7:00 AM', 'instructor' => 'Priya'],
        ['name' => 'Meditation', 'time' => '6:30 PM', 'instructor' => 'Rahul']
    ]],
    ['day' => 'Friday', 'classes' => [
        ['name' => 'Hatha Yoga', 'time' => '6:00 AM', 'instructor' => 'Anita'],
        ['name' => 'Relaxation Yoga', 'time' => '5:00 PM', 'instructor' => 'Neha']
    ]],
    ['day' => 'Saturday', 'classes' => [
        ['name' => 'Full Body Yoga', 'time' => '8:00 AM', 'instructor' => 'Arjun'],
        ['name' => 'Morning Meditation', 'time' => '10:00 AM', 'instructor' => 'Meera']
    ]]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Yoga Schedule - Yoga Studio</title>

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
        <li><a href="manage_classes.php" class="active"><i class="fas fa-spa"></i> Yoga Sessions</a></li>
        <li><a href="schedule.php"><i class="fas fa-calendar-alt"></i> Schedule</a></li>
        <li><a href="my_bookings.php"><i class="fas fa-list"></i> My Bookings</a></li>
        <li><a href="progress.php"><i class="fas fa-chart-line"></i> Progress</a></li>
        <li><a href="nutrition.php"><i class="fas fa-leaf"></i> Wellness</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">

<div class="header">
    <h1>Yoga Sessions 🧘‍♀️</h1>
</div>

<div class="schedule-container">

<?php foreach($schedule as $day): ?>
<div class="schedule-day">

<h3><?php echo $day['day']; ?></h3>

<div class="classes-list">

<?php foreach($day['classes'] as $class): ?>
<div class="schedule-class">

<div class="class-info">
<h4><?php echo $class['name']; ?></h4>
<p>Instructor: <?php echo $class['instructor']; ?></p>
</div>

<div class="class-time"><?php echo $class['time']; ?></div>

<a href="book_class.php?day=<?php echo urlencode($day['day']); ?>&class=<?php echo urlencode($class['name']); ?>&time=<?php echo urlencode($class['time']); ?>&instructor=<?php echo urlencode($class['instructor']); ?>" 
class="btn btn-small">
Book Session
</a>

</div>
<?php endforeach; ?>

</div>
</div>
<?php endforeach; ?>

</div>

</div>
</div>

</body>
</html>