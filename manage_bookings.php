<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit();
}

require_once 'db.php';
$user_id = $_SESSION['user_id'];

// Cancel booking
if (isset($_POST['cancel_booking'])) {
    $booking_id = $_POST['booking_id'];

    $stmt = $conn->prepare("DELETE FROM class_bookings WHERE id = :id AND user_id = :user_id");
    $stmt->execute([':id' => $booking_id, ':user_id' => $user_id]);
}

// Get bookings
$stmt = $conn->prepare("SELECT * FROM class_bookings WHERE user_id = :user_id ORDER BY booked_at DESC");
$stmt->execute([':user_id' => $user_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Yoga Bookings - Yoga Studio</title>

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
        <li><a href="manage_bookings.php" class="active"><i class="fas fa-list"></i> My Bookings</a></li>
        <li><a href="progress.php"><i class="fas fa-chart-line"></i> Progress</a></li>
        <li><a href="nutrition.php"><i class="fas fa-leaf"></i> Wellness</a></li>
        <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">

<div class="header">
    <h1>My Yoga Bookings 🧘‍♀️</h1>
</div>

<div class="schedule-container">

<?php if (empty($bookings)): ?>
    <p>You have no yoga bookings yet 🌿</p>
<?php else: ?>

<?php foreach($bookings as $booking): ?>
<div class="schedule-day">
    <div class="schedule-class">

        <div class="class-info">
            <h4><?php echo htmlspecialchars($booking['class_name']); ?></h4>
            <p>Instructor: <?php echo htmlspecialchars($booking['instructor']); ?></p>
        </div>

        <div class="class-time">
            <?php echo htmlspecialchars($booking['class_time']); ?> |
            <?php echo htmlspecialchars($booking['class_day']); ?>
        </div>

        <form method="post" style="display:inline;">
            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
            <button type="submit" name="cancel_booking" class="btn btn-small btn-danger">
                Cancel Session
            </button>
        </form>

    </div>
</div>
<?php endforeach; ?>

<?php endif; ?>

<div style="margin-top:15px;">
    <a href="schedule.php" class="btn btn-small">Back to Schedule</a>
</div>

</div>
</div>

</div>

</body>
</html>