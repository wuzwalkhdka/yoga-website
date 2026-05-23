<?php
session_start();

// Only instructors can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'trainer') {
    header("Location: login.php");
    exit();
}

include 'db.php';

try {
    $stmt = $conn->prepare("SELECT * FROM classes WHERE trainer_id = ? ORDER BY class_date, class_time");
    $stmt->execute([$_SESSION['user_id']]);
    $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Yoga Sessions - Yoga Studio</title>

<link rel="stylesheet" href="style_dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<div class="dashboard-container">

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">
        <h2>Yoga<span>Studio</span></h2>
        <p class="role-badge">Instructor</p>
    </div>

    <ul class="nav-links">
        <li><a href="trainer_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="trainer_dashboard.php#create"><i class="fas fa-plus-circle"></i> Create Session</a></li>
        <li><a href="my_classes.php" class="active"><i class="fas fa-spa"></i> My Sessions</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">

<div class="header">
    <h1>My Yoga Sessions 🧘‍♀️</h1>
</div>

<div class="classes-container">

<?php if (empty($sessions)): ?>
    <p>No yoga sessions created yet.</p>
<?php else: ?>

<table class="table">
    <thead>
        <tr>
            <th>Session Name</th>
            <th>Type</th>
            <th>Date</th>
            <th>Time</th>
            <th>Duration</th>
            <th>Max Capacity</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
    <?php foreach ($sessions as $session): ?>
        <tr>
            <td><?php echo htmlspecialchars($session['class_name']); ?></td>
            <td><?php echo htmlspecialchars($session['class_type']); ?></td>
            <td><?php echo date('d M Y', strtotime($session['class_date'])); ?></td>
            <td><?php echo date('g:i A', strtotime($session['class_time'])); ?></td>
            <td><?php echo htmlspecialchars($session['duration']); ?> mins</td>
            <td><?php echo htmlspecialchars($session['max_capacity']); ?></td>
            <td>
                <a href="edit_class.php?id=<?php echo $session['id']; ?>" class="btn btn-small">Edit</a>
                <a href="delete_class.php?id=<?php echo $session['id']; ?>" 
                   class="btn btn-small" style="background:#e74c3c;" 
                   onclick="return confirm('Delete this session?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php endif; ?>

</div>

<div class="form-actions" style="margin-top:20px;">
    <a href="trainer_dashboard.php" class="btn">Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>