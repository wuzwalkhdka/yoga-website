<?php
session_start();
include 'db.php';

$success_message = '';
$error_message   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullname   = trim($_POST['fullname']   ?? '');
    $email      = trim($_POST['email']      ?? '');
    $phone      = trim($_POST['phone']      ?? '');
    $specialty  = trim($_POST['specialty']  ?? '');
    $experience = intval($_POST['experience'] ?? 0);
    $schedule   = trim($_POST['schedule']   ?? '');
    $password   = $_POST['password']        ?? '';

    if (!$fullname || !$email || !$phone || !$specialty || !$password) {
        $error_message = "All fields are required.";
    } else {
        try {
            // Check if email already taken in users OR trainers
            $chk1 = $conn->prepare("SELECT id FROM users    WHERE email = ?"); $chk1->execute([$email]);
            $chk2 = $conn->prepare("SELECT id FROM trainers WHERE email = ?"); $chk2->execute([$email]);

            if ($chk1->rowCount() > 0 || $chk2->rowCount() > 0) {
                $error_message = "This email is already registered.";
            } else {
                $hashed = password_hash($password, PASSWORD_BCRYPT);

                $stmt = $conn->prepare("
                    INSERT INTO trainers (fullname, email, phone, specialty, experience, schedule, password, role)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'trainer')
                ");
                $stmt->execute([$fullname, $email, $phone, $specialty, $experience, $schedule, $hashed]);

                $success_message = "Instructor registration successful! Welcome to Yoga Studio 🧘‍♀️ You can now <a href='login.php'>login here</a>.";
            }
        } catch (PDOException $e) {
            $error_message = "Database error. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Become an Instructor - Yoga Studio</title>
<link rel="stylesheet" href="style.css">
<style>
.register-trainer{max-width:480px;margin:40px auto;background:#fff;padding:35px;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,.1)}
.register-trainer h2{color:#3e6f61;margin-bottom:20px}
.register-trainer label{display:block;margin-top:15px;font-weight:bold;color:#3e6f61}
.register-trainer input,.register-trainer select{width:100%;padding:10px;margin-top:8px;border-radius:6px;border:1px solid #ccc;font-size:14px;box-sizing:border-box}
.register-trainer .btn{margin-top:22px;width:100%;padding:12px;background:#3e6f61;color:#fff;border:none;border-radius:8px;font-size:16px;cursor:pointer;display:block}
.register-trainer .btn:hover{background:#2f5248}
.message-box{padding:12px 16px;border-radius:8px;margin-bottom:15px;font-weight:bold;text-align:center}
.success{background:#d4edda;color:#155724}
.error{background:#f8d7da;color:#721c24}
</style>
</head>
<body>

<header>
    <h1>Yoga Studio 🧘‍♀️</h1>
    <p>Join our team of mindful yoga instructors.</p>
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

<section class="register-trainer">
    <h2>Become a Yoga Instructor 🌿</h2>

    <?php if ($success_message): ?>
        <div class="message-box success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    <?php if ($error_message): ?>
        <div class="message-box error"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text"   name="fullname"   required>

        <label>Email</label>
        <input type="email"  name="email"      required>

        <label>Phone</label>
        <input type="tel"    name="phone"      required>

        <label>Yoga Specialty</label>
        <input type="text"   name="specialty"  placeholder="e.g. Hatha, Vinyasa, Meditation" required>

        <label>Years of Experience</label>
        <input type="number" name="experience" min="0" placeholder="e.g. 3">

        <label>Available Schedule</label>
        <input type="text"   name="schedule"   placeholder="e.g. Mon-Fri mornings">

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Register as Instructor</button>
    </form>
</section>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Yoga Studio. All rights reserved.</p>
</footer>

</body>
</html>
