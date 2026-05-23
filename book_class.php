<?php
session_start();

// Only members allowed
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$user_id = $_SESSION['user_id'];

// Handle booking
if (isset($_POST['book_class'])) {

    $day = $_POST['day'];
    $class_name = $_POST['class_name'];
    $time = $_POST['time'];
    $instructor = $_POST['instructor'];

    // Prevent duplicate booking
    $check = $conn->prepare("
        SELECT * FROM class_bookings 
        WHERE user_id = :user_id 
        AND class_day = :day 
        AND class_name = :class_name 
        AND class_time = :time
    ");

    $check->execute([
        ':user_id' => $user_id,
        ':day' => $day,
        ':class_name' => $class_name,
        ':time' => $time
    ]);

    if ($check->rowCount() === 0) {

        $stmt = $conn->prepare("
            INSERT INTO class_bookings 
            (user_id, class_day, class_name, class_time, instructor, booked_at) 
            VALUES 
            (:user_id, :day, :class_name, :time, :instructor, NOW())
        ");

        $stmt->execute([
            ':user_id' => $user_id,
            ':day' => $day,
            ':class_name' => $class_name,
            ':time' => $time,
            ':instructor' => $instructor
        ]);
    }

    header("Location: manage_bookings.php?success=Yoga session booked successfully");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Confirm Yoga Session</title>

<link rel="stylesheet" href="style_dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<div class="dashboard-container">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">
        <h2>Yoga<span>Studio</span></h2>
    </div>

    <ul class="nav-links">
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
        <li><a href="schedule.php"><i class="fas fa-calendar-alt"></i> Schedule</a></li>
        <li><a href="manage_bookings.php"><i class="fas fa-list"></i> My Bookings</a></li>
        <li><a href="progress.php"><i class="fas fa-chart-line"></i> Progress</a></li>
        <li><a href="nutrition.php"><i class="fas fa-leaf"></i> Wellness</a></li>
        <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- MAIN -->
<div class="main-content">

<div class="header">
    <h1>Confirm Yoga Session 🧘‍♀️</h1>
</div>

<div class="schedule-container">

<?php if(isset($_GET['day'], $_GET['class'], $_GET['time'], $_GET['instructor'])): ?>

<form method="post" class="booking-form">

<input type="hidden" name="day" value="<?= htmlspecialchars($_GET['day']); ?>">
<input type="hidden" name="class_name" value="<?= htmlspecialchars($_GET['class']); ?>">
<input type="hidden" name="time" value="<?= htmlspecialchars($_GET['time']); ?>">
<input type="hidden" name="instructor" value="<?= htmlspecialchars($_GET['instructor']); ?>">

<p>
You are booking: <strong><?= htmlspecialchars($_GET['class']); ?></strong><br>
Day: <?= htmlspecialchars($_GET['day']); ?><br>
Time: <?= htmlspecialchars($_GET['time']); ?><br>
Instructor: <?= htmlspecialchars($_GET['instructor']); ?>
</p>

<button type="submit" name="book_class" class="btn">Confirm Booking</button>
<a href="schedule.php" class="btn btn-small">Cancel</a>

</form>

<?php else: ?>

<p>No yoga session selected.</p>
<a href="schedule.php" class="btn">Back to Schedule</a>

<?php endif; ?>

</div>

</div>
</div>

</body>
</html>