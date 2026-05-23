<?php
session_start();

// Already logged in? Redirect to their dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin')        header("Location: admin_dashboard.php");
    elseif ($_SESSION['role'] === 'trainer')  header("Location: trainer_dashboard.php");
    else                                       header("Location: dashboard.php");
    exit();
}

include 'db.php';

$login_error = '';

if (isset($_POST['login'])) {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        // ── Step 1: Check users table (members + admins) ──
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role']     = $user['role'];
            $_SESSION['email']    = $user['email'];

            if ($user['role'] === 'admin')       { header("Location: admin_dashboard.php"); exit(); }
            else                                 { header("Location: dashboard.php");        exit(); }
        }

        // ── Step 2: Check trainers table ──
        $stmt2 = $conn->prepare("SELECT * FROM trainers WHERE email = ?");
        $stmt2->execute([$email]);
        $trainer = $stmt2->fetch(PDO::FETCH_ASSOC);

        if ($trainer && password_verify($password, $trainer['password'])) {
            $_SESSION['user_id']  = $trainer['id'];
            $_SESSION['fullname'] = $trainer['fullname'];
            $_SESSION['role']     = 'trainer';
            $_SESSION['email']    = $trainer['email'];
            header("Location: trainer_dashboard.php");
            exit();
        }

        $login_error = "Invalid email or password.";

    } catch (PDOException $e) {
        $login_error = "Database error. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Yoga Studio</title>
<link rel="stylesheet" href="style.css">
<style>
.login-form{max-width:400px;margin:60px auto;background:#fff;padding:35px;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,.1);text-align:center}
.login-form h2{color:#3e6f61;margin-bottom:20px}
.login-form input{width:100%;padding:12px;margin:10px 0;border-radius:6px;border:1px solid #ccc;font-size:15px;box-sizing:border-box}
.login-form button{margin-top:15px;width:100%;padding:12px;background:#3e6f61;color:#fff;border:none;border-radius:8px;font-size:16px;cursor:pointer}
.login-form button:hover{background:#2f5248}
.extra-links{margin-top:18px;font-size:14px;color:#555}
.error-box{background:#f8d7da;color:#721c24;padding:12px;border-radius:8px;margin-bottom:15px;font-weight:bold}
</style>
</head>
<body>

<header>
    <h1>Yoga Studio 🧘‍♀️</h1>
    <p>Find balance, peace, and wellness through yoga.</p>
    <nav>
        <a href="index.html">Home</a> |
        <a href="about.html">About</a> |
        <a href="schedule.html">Schedule</a> |
        <a href="register_member.php">Join Now</a> |
        <a href="register_trainer.php">Become Instructor</a> |
        <a href="membership_plans.html">Plans</a> |
        <a href="contact.php">Contact</a> |
        <a href="login.php">Login</a>
    </nav>
</header>

<section class="login-form">
    <h2>Login to Your Account 🌿</h2>

    <?php if ($login_error): ?>
    <div class="error-box"><?php echo htmlspecialchars($login_error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email"    name="email"    placeholder="Enter your email"    required>
        <input type="password" name="password" placeholder="Enter your password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <p class="extra-links">
        Don't have an account? <a href="register_member.php">Join as Member</a><br>
        Are you an instructor? <a href="register_trainer.php">Register as Instructor</a>
    </p>
</section>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Yoga Studio. All rights reserved.</p>
</footer>

</body>
</html>
