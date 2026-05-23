<?php
session_start();

if (!isset($_SESSION['user_id'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'db.php';

$adminName = $_SESSION['fullname'] ?? 'Admin';
$success = '';
$error   = '';

// ── ADD INSTRUCTOR ──
if (isset($_POST['add_trainer'])) {
    $fullname   = trim($_POST['fullname']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $specialty  = trim($_POST['specialty']);
    $experience = intval($_POST['experience'] ?? 0);
    $schedule   = trim($_POST['schedule']);
    $password   = $_POST['password'];

    if ($fullname && $email && $phone && $specialty && $password) {
        try {
            $chk = $conn->prepare("SELECT id FROM trainers WHERE email = ?");
            $chk->execute([$email]);
            if ($chk->rowCount() > 0) {
                $error = "Email already registered.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("
                    INSERT INTO trainers (fullname, email, phone, specialty, experience, schedule, password, role)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'trainer')
                ");
                $stmt->execute([$fullname, $email, $phone, $specialty, $experience, $schedule, $hashed]);
                $success = "Instructor added successfully 🌿";
            }
        } catch (Exception $e) {
            $error = "Error adding instructor: " . $e->getMessage();
        }
    } else {
        $error = "All fields are required.";
    }
}

// ── DELETE INSTRUCTOR ──
if (isset($_POST['delete_trainer'])) {
    $id = intval($_POST['trainer_id']);
    try {
        $conn->prepare("DELETE FROM trainers WHERE id = ?")->execute([$id]);
        $success = "Instructor deleted.";
    } catch (Exception $e) {
        $error = "Error deleting instructor.";
    }
}

// ── FETCH ALL INSTRUCTORS ──
$trainers = $conn->query("SELECT * FROM trainers ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

function safe($v) { return htmlspecialchars($v ?? ''); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Instructors - Yoga Studio</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="admin.css">
</head>
<body>

<header>
<div class="container">
    <h1>Yoga Studio Admin 🧘‍♀️</h1>
    <p class="meta">Welcome, <?php echo safe($adminName); ?></p>
    <nav>
        <a href="admin_dashboard.php">Dashboard</a> |
        <a href="manage_members.php">Members</a> |
        <a href="manage_trainers.php">Instructors</a> |
        <a href="manage_messages.php">Messages</a> |
        <a href="logout.php">Logout</a>
    </nav>
</div>
</header>

<main class="container">

<h2>Manage Yoga Instructors 🌿</h2>

<?php if ($success): ?><p class="success"><?php echo safe($success); ?></p><?php endif; ?>
<?php if ($error):   ?><p class="error"><?php echo safe($error); ?></p><?php endif; ?>

<section class="card">
<h3>Add New Instructor</h3>
<form method="POST">
    <input type="text"     name="fullname"   placeholder="Full Name"          required>
    <input type="email"    name="email"      placeholder="Email"               required>
    <input type="tel"      name="phone"      placeholder="Phone"               required>
    <input type="text"     name="specialty"  placeholder="Yoga Specialty"      required>
    <input type="number"   name="experience" placeholder="Years of Experience" min="0">
    <textarea name="schedule" placeholder="Available schedule (e.g. Mon-Fri 6AM-10AM)"></textarea>
    <input type="password" name="password"   placeholder="Password"            required>
    <button type="submit" name="add_trainer" class="btn">Add Instructor</button>
</form>
</section>

<section class="card">
<h3>Instructor List (<?php echo count($trainers); ?>)</h3>
<?php if ($trainers): ?>
<table>
<thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Specialty</th><th>Experience</th><th>Schedule</th><th>Action</th></tr></thead>
<tbody>
<?php foreach ($trainers as $t): ?>
<tr>
    <td><?php echo safe($t['fullname']); ?></td>
    <td><?php echo safe($t['email']); ?></td>
    <td><?php echo safe($t['phone']); ?></td>
    <td><?php echo safe($t['specialty']); ?></td>
    <td><?php echo safe($t['experience']); ?> yrs</td>
    <td><?php echo safe($t['schedule']); ?></td>
    <td>
        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this instructor?');">
            <input type="hidden" name="trainer_id" value="<?php echo $t['id']; ?>">
            <button type="submit" name="delete_trainer" class="btn btn-danger">Delete</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php else: ?>
<p>No instructors found.</p>
<?php endif; ?>
</section>

</main>
<footer><p>&copy; <?php echo date("Y"); ?> Yoga Studio. All rights reserved.</p></footer>
</body>
</html>
