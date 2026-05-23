<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ✅ FIXED: Use PDO (same as rest of project)
$stmt = $conn->prepare("SELECT * FROM bookings WHERE user_id = ?");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Bookings - Yoga Studio</title>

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
        <li><a href="schedule.php"><i class="fas fa-calendar-alt"></i> Schedule</a></li>
        <li><a href="my_bookings.php" class="active"><i class="fas fa-list"></i> My Bookings</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">

<div class="header">
    <h1>My Yoga Bookings 🧘‍♀️</h1>
</div>

<div class="content">

<?php if (!empty($bookings)): ?>

<table class="table">
    <tr>
        <th>Session Name</th>
        <th>Day</th>
        <th>Time</th>
        <th>Instructor</th>
        <th>Booked On</th>
    </tr>

    <?php foreach ($bookings as $row): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['class_name']); ?></td>
        <td><?php echo htmlspecialchars($row['class_day']); ?></td>
        <td><?php echo htmlspecialchars($row['class_time']); ?></td>
        <td><?php echo htmlspecialchars($row['instructor']); ?></td>
        <td><?php echo htmlspecialchars($row['booking_date']); ?></td>
    </tr>
    <?php endforeach; ?>

</table>

<?php else: ?>
    <p>No yoga sessions booked yet 🌿</p>
<?php endif; ?>

</div>
</div>

</div>

</body>
</html>