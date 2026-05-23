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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['update_profile'])) {
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];

        $stmt = $conn->prepare("UPDATE users SET fullname = ?, email = ?, phone = ? WHERE id = ?");
        if ($stmt->execute([$fullname, $email, $phone, $_SESSION['user_id']])) {
            $message = "Profile updated successfully 🌿";
        }
    }

    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if (password_verify($current_password, $user['password'])) {
            if ($new_password === $confirm_password) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed_password, $_SESSION['user_id']]);
                $message = "Password changed successfully 🔐";
            } else {
                $message = "Passwords do not match!";
            }
        } else {
            $message = "Incorrect current password!";
        }
    }

    if (isset($_POST['update_notifications'])) {
        $message = "Notification preferences updated 🧘‍♀️";
    }

    if (isset($_POST['update_privacy'])) {
        $message = "Privacy settings updated 🔒";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Settings - Yoga Studio</title>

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
        <li><a href="progress.php"><i class="fas fa-chart-line"></i> Progress</a></li>
        <li><a href="nutrition.php"><i class="fas fa-leaf"></i> Wellness</a></li>
        <li><a href="settings.php" class="active"><i class="fas fa-cog"></i> Settings</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">

<div class="header">
    <h1>Account Settings 🧘‍♀️</h1>
    <p>Manage your personal details and wellness preferences 🌿</p>
</div>

<?php if ($message): ?>
    <div class="success-message"><?php echo $message; ?></div>
<?php endif; ?>

<div class="settings-grid">

<!-- Profile -->
<div class="settings-section">
<h3><i class="fas fa-user-cog"></i> Profile</h3>

<form method="POST">
<input type="text" name="fullname" value="<?php echo $user['fullname']; ?>" required>
<input type="email" name="email" value="<?php echo $user['email']; ?>" required>
<input type="tel" name="phone" value="<?php echo $user['phone']; ?>">

<button type="submit" name="update_profile" class="btn">Update Profile 🌿</button>
</form>
</div>

<!-- Password -->
<div class="settings-section">
<h3><i class="fas fa-lock"></i> Change Password</h3>

<form method="POST">
<input type="password" name="current_password" placeholder="Current Password" required>
<input type="password" name="new_password" placeholder="New Password" required>
<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<button type="submit" name="change_password" class="btn">Change Password</button>
</form>
</div>

<!-- Notifications -->
<div class="settings-section">
<h3><i class="fas fa-bell"></i> Notifications</h3>

<form method="POST">
<label><input type="checkbox" checked> Email Notifications</label><br>
<label><input type="checkbox"> SMS Notifications</label><br>
<label><input type="checkbox" checked> Session Reminders</label><br>
<label><input type="checkbox" checked> Yoga Class Alerts</label><br>

<button type="submit" name="update_notifications" class="btn">Save</button>
</form>
</div>

<!-- Privacy -->
<div class="settings-section">
<h3><i class="fas fa-shield-alt"></i> Privacy</h3>

<form method="POST">
<select name="profile_visibility">
<option>Public</option>
<option>Members Only</option>
<option>Private</option>
</select>

<label><input type="checkbox" checked> Show Session Progress</label><br>
<label><input type="checkbox" checked> Show Session History</label><br>

<button type="submit" name="update_privacy" class="btn">Save</button>
</form>
</div>

</div>
</div>
</div>

</body>
</html>