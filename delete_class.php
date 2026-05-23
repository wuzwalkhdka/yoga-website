<?php
session_start();
require_once 'db.php';

// Only yoga instructors can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'trainer') {
    header("Location: login.php");
    exit();
}

// Validate class ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid yoga session.");
}

$trainer_id = $_SESSION['user_id'];
$class_id = (int) $_GET['id'];

try {
    // Delete yoga session
    $stmt = $conn->prepare("DELETE FROM classes WHERE id = ? AND trainer_id = ?");
    $stmt->execute([$class_id, $trainer_id]);

    // Check if anything was deleted
    if ($stmt->rowCount() > 0) {
        header("Location: my_classes.php?success=Yoga session deleted successfully");
    } else {
        header("Location: my_classes.php?error=Session not found or access denied");
    }

} catch(PDOException $e) {
    header("Location: my_classes.php?error=Database error");
}

exit();
?>