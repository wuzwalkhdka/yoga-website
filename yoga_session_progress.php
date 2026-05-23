<?php
session_start();

// Access control
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit();
}

// Get yoga session details
$session_name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : 'Yoga Session';
$duration_minutes = isset($_GET['duration']) ? (int)$_GET['duration'] : 30;
$duration_seconds = $duration_minutes * 60;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $session_name; ?> - In Progress</title>

    <link rel="stylesheet" href="style_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background: #eef7f1;
            font-family: 'Segoe UI', sans-serif;
        }

        .session-box {
            text-align: center;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 500px;
        }

        .session-box h1 {
            color: #2e7d32;
        }

        .timer {
            font-size: 3rem;
            margin: 20px 0;
            color: #43a047;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #66bb6a, #43a047);
            color: #fff;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="session-box">
    <h1><?php echo $session_name; ?> 🧘‍♀️</h1>
    <p>Session in progress... Focus on your breath 🌿</p>

    <div class="timer" id="timer">00:00</div>

    <a href="yoga_sessions.php" class="btn">End Session</a>
</div>

<script>
    let totalSeconds = <?php echo $duration_seconds; ?>;
    const timerDisplay = document.getElementById('timer');

    function updateTimer() {
        const minutes = Math.floor(totalSeconds / 60);
        const seconds = totalSeconds % 60;

        timerDisplay.textContent =
            `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

        if (totalSeconds > 0) {
            totalSeconds--;
        } else {
            clearInterval(timerInterval);
            timerDisplay.textContent = "Session Complete 🌿";
        }
    }

    const timerInterval = setInterval(updateTimer, 1000);
    updateTimer();
</script>

</body>
</html>