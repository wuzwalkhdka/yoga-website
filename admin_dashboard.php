<?php
session_start();

// Access control
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Admin profile
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

// Stats
$total_members = $conn->query("SELECT COUNT(*) FROM users WHERE role='member'")->fetchColumn();
$total_trainers = $conn->query("SELECT COUNT(*) FROM trainers")->fetchColumn();
$total_classes = $conn->query("SELECT COUNT(*) FROM classes")->fetchColumn();
$total_admins = $conn->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();

// Messages
$stmt = $conn->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 10");
$stmt->execute();
$contact_messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Members & Trainers
$recent_members = $conn->query("SELECT fullname, email, created_at FROM users WHERE role='member' ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
$recent_trainers = $conn->query("SELECT fullname, email, created_at FROM trainers ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Assign class
if (isset($_POST['assign_class'])) {
    $stmt = $conn->prepare("INSERT INTO class_bookings (user_id, class_day, class_name, class_time, instructor, booked_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$_POST['member_id'], $_POST['class_day'], $_POST['class_name'], $_POST['class_time'], $_POST['instructor']]);
}

// Cancel booking
if (isset($_POST['cancel_booking'])) {
    $stmt = $conn->prepare("DELETE FROM class_bookings WHERE id = ?");
    $stmt->execute([$_POST['booking_id']]);
}

// Fetch bookings
$bookings = $conn->query("
    SELECT cb.*, u.fullname AS member_name
    FROM class_bookings cb
    JOIN users u ON cb.user_id = u.id
    ORDER BY cb.booked_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Members list
$members = $conn->query("SELECT id, fullname FROM users WHERE role='member'")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Yoga Studio</title>

<link rel="stylesheet" href="admin_panel.css">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<header>
<div class="container">
<h1>Yoga Studio 🧘‍♀️</h1>
<p class="meta">Welcome, <?= htmlspecialchars($admin['fullname']) ?></p>

<nav>
<a href="admin_dashboard.php">Dashboard</a> |
<a href="manage_members.php">Members</a> |
<a href="manage_trainers.php">Instructors</a> |
<a href="manage_bookings.php">Bookings</a> |
<a href="logout.php">Logout</a>
</nav>
</div>
</header>

<main class="container">

<h2>Admin Dashboard</h2>

<!-- STATS -->
<div class="stats-grid">
<div class="stat-card"><h3><?= $total_members ?></h3><p>Members</p></div>
<div class="stat-card"><h3><?= $total_trainers ?></h3><p>Instructors</p></div>
<div class="stat-card"><h3><?= $total_classes ?></h3><p>Yoga Sessions</p></div>
<div class="stat-card"><h3><?= $total_admins ?></h3><p>Admins</p></div>
</div>

<div class="sections">

<!-- PROFILE -->
<div class="card">
<h3>Admin Profile</h3>
<p><strong>Name:</strong> <?= htmlspecialchars($admin['fullname']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($admin['email']) ?></p>
</div>

<!-- MEMBERS -->
<div class="card">
<h3>Recent Members</h3>
<?php foreach($recent_members as $m): ?>
<p><?= htmlspecialchars($m['fullname']) ?> (<?= $m['email'] ?>)</p>
<?php endforeach; ?>
<a href="manage_members.php" class="btn">View All</a>
</div>

<!-- TRAINERS -->
<div class="card">
<h3>Recent Instructors</h3>
<?php foreach($recent_trainers as $t): ?>
<p><?= htmlspecialchars($t['fullname']) ?> (<?= $t['email'] ?>)</p>
<?php endforeach; ?>
<a href="manage_trainers.php" class="btn">View All</a>
</div>

<!-- MESSAGES -->
<div class="card">
<h3>Messages</h3>
<?php foreach($contact_messages as $msg): ?>
<p><strong><?= $msg['name'] ?>:</strong> <?= substr($msg['message'],0,30) ?>...</p>
<?php endforeach; ?>
<a href="manage_messages.php" class="btn">Manage Messages</a>
</div>

<!-- BOOKINGS -->
<div class="card">
<h3>Manage Yoga Sessions</h3>

<form method="post">
<select name="member_id">
<?php foreach($members as $m): ?>
<option value="<?= $m['id'] ?>"><?= $m['fullname'] ?></option>
<?php endforeach; ?>
</select>

<input type="text" name="class_name" placeholder="Session Name" required>
<input type="text" name="class_day" placeholder="Day" required>
<input type="text" name="class_time" placeholder="Time" required>
<input type="text" name="instructor" placeholder="Instructor" required>

<button name="assign_class" class="btn">Assign</button>
</form>

<?php foreach($bookings as $b): ?>
<p>
<?= $b['member_name'] ?> - <?= $b['class_name'] ?>
<form method="post" style="display:inline;">
<input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
<button name="cancel_booking" class="btn btn-danger">Cancel</button>
</form>
</p>
<?php endforeach; ?>

</div>

</div>

</main>

<footer>
<p>&copy; <?= date("Y") ?> Yoga Studio</p>
</footer>

</body>
</html>