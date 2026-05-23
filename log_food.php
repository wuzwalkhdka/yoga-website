<?php
session_start();
include 'db.php';

// Only logged-in members can log food
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $food_name = trim($_POST['food_name']);
    $calories  = (int)$_POST['calories'];
    $protein   = (int)$_POST['protein'];
    $carbs     = (int)$_POST['carbs'];
    $fat       = (int)$_POST['fat'];
    $user_id   = $_SESSION['user_id'];

    try {
        // ✅ FIX: Use PDO
        $stmt = $conn->prepare("
            INSERT INTO food_logs (user_id, food_name, calories, protein, carbs, fat)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([$user_id, $food_name, $calories, $protein, $carbs, $fat]);

    } catch(PDOException $e) {
        die("Database error.");
    }

    header("Location: nutrition.php");
    exit();
}
?>