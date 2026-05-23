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

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $plan     = $_POST['plan'];
    $goals    = trim($_POST['goals']);

    try {
        $stmt = $conn->prepare("UPDATE users SET fullname=?, email=?, phone=?, plan=?, goals=? WHERE id=?");
        $stmt->execute([$fullname, $email, $phone, $plan, $goals, $_SESSION['user_id']]);
        $_SESSION['fullname'] = $fullname;
        $message = "Profile updated successfully 🌿";

        // Refresh user data
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Error updating profile. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Profile - Yoga Studio</title>
<link rel="stylesheet" href="style_dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.profile-form{max-width:600px}
.form-group{margin-bottom:1.2rem}
.form-group label{display:block;margin-bottom:5px;font-weight:bold;color:#3e6f61}
.form-group input,.form-group select,.form-group textarea{width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;font-size:14px;box-sizing:border-box}
.form-group textarea{height:100px;resize:vertical}
.success-message{background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin-bottom:15px}
</style>
</head>
<body>

<div class="dashboard-container">

<div class="sidebar">
    <div class="logo"><h2>Yoga<span>Studio</span></h2></div>
    <ul class="nav-links">
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="profile.php" class="active"><i class="fas fa-user"></i> Profile</a></li>
        <li><a href="manage_classes.php"><i class="fas fa-spa"></i> Yoga Sessions</a></li>
        <li><a href="schedule.php"><i class="fas fa-calendar-alt"></i> Schedule</a></li>
        <li><a href="manage_bookings.php"><i class="fas fa-list"></i> My Bookings</a></li>
        <li><a href="progress.php"><i class="fas fa-chart-line"></i> Progress</a></li>
        <li><a href="nutrition.php"><i class="fas fa-leaf"></i> Wellness</a></li>
        <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">

<div class="header">
    <h1>Your Profile 🧘‍♀️</h1>
</div>

<?php if ($message): ?>
<div class="success-message"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<div class="profile-form">
<form method="POST">
    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
    </div>
    <div class="form-group">
        <label>Yoga Plan</label>
        <select name="plan">
            <option value="basic"    <?php echo ($user['plan']=='basic'   ?'selected':''); ?>>🌿 Basic</option>
            <option value="standard" <?php echo ($user['plan']=='standard'?'selected':''); ?>>🧘 Standard</option>
            <option value="premium"  <?php echo ($user['plan']=='premium' ?'selected':''); ?>>✨ Premium</option>
            <option value="family"   <?php echo ($user['plan']=='family'  ?'selected':''); ?>>👨‍👩‍👧 Family</option>
            <option value="student"  <?php echo ($user['plan']=='student' ?'selected':''); ?>>🎓 Student</option>
        </select>
    </div>
    <div class="form-group">
        <label>Your Goals</label>
        <textarea name="goals"><?php echo htmlspecialchars($user['goals'] ?? ''); ?></textarea>
    </div>
    <button type="submit" class="btn">Update Profile 🌿</button>
</form>
</div>

</div>
</div>

</body>
</html>
