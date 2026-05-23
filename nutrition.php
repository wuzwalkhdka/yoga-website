<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Wellness - Yoga Studio</title>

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
        <li><a href="nutrition.php" class="active"><i class="fas fa-leaf"></i> Wellness</a></li>
        <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">

<div class="header">
    <h1>Wellness & Mindfulness 🌿</h1>
    <p>Support your yoga journey with healthy habits</p>
</div>

<!-- Wellness Tips -->
<div class="dashboard-card">
    <h3>Daily Wellness Tips</h3>

    <ul>
        <li>💧 Stay hydrated throughout the day</li>
        <li>🥗 Eat balanced and mindful meals</li>
        <li>🧘 Practice breathing exercises daily</li>
        <li>😴 Get enough sleep (7–8 hours)</li>
        <li>🌿 Take time for meditation and relaxation</li>
    </ul>
</div>

<!-- Meal Suggestions -->
<div class="dashboard-card">
    <h3>Healthy Meal Suggestions</h3>

    <table>
        <tr>
            <th>Meal</th>
            <th>Suggestion</th>
        </tr>

        <tr>
            <td>Breakfast</td>
            <td>Oatmeal, fruits, herbal tea</td>
        </tr>

        <tr>
            <td>Lunch</td>
            <td>Vegetable salad, whole grains</td>
        </tr>

        <tr>
            <td>Dinner</td>
            <td>Light meal with soup or steamed veggies</td>
        </tr>
    </table>
</div>

<!-- Mindfulness Section -->
<div class="dashboard-card">
    <h3>Mindfulness Practice</h3>

    <p>
        Take 5–10 minutes daily to focus on your breath.  
        Sit comfortably, close your eyes, and relax your mind.
    </p>
</div>

</div>
</div>

</body>
</html>