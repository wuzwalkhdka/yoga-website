<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'db.php';

// DELETE MESSAGE
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    if ($stmt->execute([$delete_id])) {
        $_SESSION['success'] = "Message deleted successfully.";
    } else {
        $_SESSION['error'] = "Failed to delete message.";
    }
    header("Location: manage_messages.php");
    exit();
}

// TOGGLE STATUS
if (isset($_GET['toggle_status'])) {
    $toggle_id = intval($_GET['toggle_status']);

    $stmt = $conn->prepare("SELECT status FROM contact_messages WHERE id = ?");
    $stmt->execute([$toggle_id]);
    $msg = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($msg) {
        $new_status = ($msg['status'] === 'read') ? 'pending' : 'read';
        $update_stmt = $conn->prepare("UPDATE contact_messages SET status = ? WHERE id = ?");
        $update_stmt->execute([$new_status, $toggle_id]);
    }

    header("Location: manage_messages.php");
    exit();
}

// FETCH MESSAGES
$stmt = $conn->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC");
$stmt->execute();
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Messages - Yoga Studio</title>

<link rel="stylesheet" href="style.css">

<style>
.container {
    max-width: 1000px;
    margin: 2rem auto;
    padding: 0 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 0.8rem;
    border: 1px solid #ddd;
}

th {
    background: #f0f8f5;
}

tr.read {
    background: #e8f5e9;
}

.actions a {
    margin-right: 5px;
    padding: 5px 10px;
    color: white;
    text-decoration: none;
    border-radius: 4px;
}

.view-btn { background: #3498db; }
.delete-btn { background: #e74c3c; }
.toggle-btn { background: #2ecc71; }

.success { background: #d4edda; padding: 10px; margin: 10px 0; }
.error { background: #f8d7da; padding: 10px; margin: 10px 0; }
</style>

</head>

<body>

<header>
    <h1>Yoga Studio Admin 🧘‍♀️</h1>
    <nav>
        <a href="admin_dashboard.php">Dashboard</a> |
        <a href="manage_messages.php">Messages</a> |
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">

<h2>Contact Messages 🌿</h2>

<?php if (isset($_SESSION['success'])): ?>
    <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Subject</th>
    <th>Status</th>
    <th>Date</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php if ($messages): ?>
    <?php foreach ($messages as $msg): ?>
    <tr class="<?= $msg['status']; ?>">
        <td><?= $msg['id']; ?></td>
        <td><?= htmlspecialchars($msg['name']); ?></td>
        <td><?= htmlspecialchars($msg['email']); ?></td>
        <td><?= htmlspecialchars($msg['subject']); ?></td>
        <td><?= ucfirst($msg['status']); ?></td>
        <td><?= date('d M Y', strtotime($msg['created_at'])); ?></td>

        <td class="actions">
            <a href="view_message.php?id=<?= $msg['id']; ?>" class="view-btn">View</a>

            <a href="manage_messages.php?toggle_status=<?= $msg['id']; ?>" class="toggle-btn">
                <?= ($msg['status'] === 'read') ? 'Mark Pending' : 'Mark Read'; ?>
            </a>

            <a href="manage_messages.php?delete_id=<?= $msg['id']; ?>" 
               class="delete-btn"
               onclick="return confirm('Delete this message?')">
               Delete
            </a>
        </td>
    </tr>
    <?php endforeach; ?>

<?php else: ?>
<tr>
    <td colspan="7" style="text-align:center;">No messages yet 🌿</td>
</tr>
<?php endif; ?>

</tbody>
</table>

</div>

<footer>
<p>&copy; <?= date("Y"); ?> Yoga Studio. All rights reserved.</p>
</footer>

</body>
</html>