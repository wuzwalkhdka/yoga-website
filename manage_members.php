<?php
session_start();

if (!isset($_SESSION['user_id'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'db.php';

$adminId = (int)$_SESSION['user_id'];
$adminName = $_SESSION['fullname'] ?? 'Admin';

$success = '';
$error = '';

// ADD MEMBER
if (isset($_POST['add_member'])) {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $plan = trim($_POST['plan']);
    $goals = trim($_POST['goals']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($fullname && $email && $phone && $plan && $password) {
        try {
            $stmt = $conn->prepare("
                INSERT INTO users (fullname, email, phone, plan, goals, password, role, created_at)
                VALUES (?, ?, ?, ?, ?, ?, 'member', NOW())
            ");
            $stmt->execute([$fullname, $email, $phone, $plan, $goals, $password]);

            $success = "Member added successfully 🌿";
        } catch (Exception $e) {
            $error = "Error adding member.";
        }
    } else {
        $error = "All fields are required.";
    }
}

// DELETE MEMBER
if (isset($_POST['delete_member'])) {
    $memberId = (int)$_POST['member_id'];

    try {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'member'");
        $stmt->execute([$memberId]);

        $success = "Member deleted successfully.";
    } catch (Exception $e) {
        $error = "Error deleting member.";
    }
}

// FETCH MEMBERS
$stmt = $conn->prepare("
    SELECT id, fullname, email, phone, plan, goals, created_at 
    FROM users 
    WHERE role = 'member' 
    ORDER BY created_at DESC
");
$stmt->execute();
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Members - Yoga Studio</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="admin.css">
</head>

<body>

<header>
<div class="container">
    <h1>Yoga Studio Admin 🧘‍♀️</h1>
    <p class="meta">Welcome, <?= htmlspecialchars($adminName) ?></p>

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

<h2>Manage Yoga Members 🌿</h2>

<?php if ($success): ?>
<p class="success"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<?php if ($error): ?>
<p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<!-- ADD MEMBER -->
<section class="card">
<h3>Add New Member</h3>

<form method="POST">
<input type="text" name="fullname" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="tel" name="phone" placeholder="Phone" required>

<select name="plan" required>
<option value="">Select Yoga Plan</option>
<option value="basic">🌿 Basic</option>
<option value="standard">🧘 Standard</option>
<option value="premium">✨ Premium</option>
</select>

<textarea name="goals" placeholder="Wellness goals (flexibility, mindfulness, stress relief...)"></textarea>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="add_member" class="btn">Add Member</button>
</form>
</section>

<!-- MEMBERS LIST -->
<section class="card">
<h3>Members List (<?= count($members) ?>)</h3>

<?php if (!empty($members)): ?>

<table>
<thead>
<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Plan</th>
<th>Goals</th>
<th>Joined</th>
<th>Actions</th>
</tr>
</thead>

<tbody>
<?php foreach ($members as $m): ?>
<tr>
<td><?= htmlspecialchars($m['fullname']) ?></td>
<td><?= htmlspecialchars($m['email']) ?></td>
<td><?= htmlspecialchars($m['phone']) ?></td>
<td><?= htmlspecialchars(ucfirst($m['plan'])) ?></td>
<td><?= htmlspecialchars(substr($m['goals'], 0, 40)) ?>...</td>
<td><?= date('d M Y', strtotime($m['created_at'])) ?></td>

<td>
<form method="POST" style="display:inline;" onsubmit="return confirm('Delete this member?');">
<input type="hidden" name="member_id" value="<?= $m['id'] ?>">
<button type="submit" name="delete_member" class="btn btn-danger">Delete</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</tbody>

</table>

<?php else: ?>
<p class="empty">No members found 🌿</p>
<?php endif; ?>

</section>

</main>

<footer>
<div class="container">
<p>&copy; <?= date("Y"); ?> Yoga Studio. All rights reserved.</p>
</div>
</footer>

</body>
</html>