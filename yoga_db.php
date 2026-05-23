<?php
// yoga_db.php - Setup file for Yoga Studio 🌿

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "yoga_db";

try {
    // Connect without selecting DB
    $conn = new PDO("mysql:host=$servername", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database
    $conn->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    $conn->exec("USE $dbname");

    echo "<h2>🌿 Yoga Database Connected</h2>";

    // ================= USERS =================
    $conn->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fullname VARCHAR(100),
        email VARCHAR(100) UNIQUE,
        phone VARCHAR(20),
        password VARCHAR(255),
        role ENUM('member','trainer','admin') DEFAULT 'member',
        plan VARCHAR(50),
        goals TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    echo "✅ Users table created<br>";

    // ================= TRAINERS =================
    $conn->exec("CREATE TABLE IF NOT EXISTS trainers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fullname VARCHAR(100),
        email VARCHAR(100),
        specialty VARCHAR(100),
        experience INT
    )");

    echo "✅ Instructors table created<br>";

    // ================= CLASSES =================
    $conn->exec("CREATE TABLE IF NOT EXISTS classes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        class_name VARCHAR(100),
        class_type VARCHAR(50),
        class_date DATE,
        class_time TIME,
        duration INT,
        trainer_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    echo "✅ Yoga classes table created<br>";

    // ================= BOOKINGS =================
    $conn->exec("CREATE TABLE IF NOT EXISTS class_bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        class_name VARCHAR(100),
        class_day VARCHAR(50),
        class_time VARCHAR(50),
        instructor VARCHAR(100),
        booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    echo "✅ Bookings table created<br>";

    // ================= CONTACT =================
    $conn->exec("CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        email VARCHAR(100),
        subject VARCHAR(100),
        message TEXT,
        status ENUM('pending','read') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    echo "✅ Contact messages table created<br>";

    // ================= WELLNESS =================
    $conn->exec("CREATE TABLE IF NOT EXISTS food_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        food_name VARCHAR(100),
        calories INT,
        protein INT,
        carbs INT,
        fat INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    echo "✅ Wellness logs table created<br>";

    // ================= ADMIN USER =================
    $adminPass = password_hash("yogaadmin123", PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT IGNORE INTO users (fullname, email, password, role)
        VALUES (?, ?, ?, 'admin')
    ");

    $stmt->execute(['Yoga Admin', 'admin@yogastudio.com', $adminPass]);

    echo "✅ Admin user created (admin@yogastudio.com / yogaadmin123)<br>";

    // ================= SAMPLE CLASSES =================
    $classes = [
        ['Hatha Yoga', 'Beginner', '2026-03-25', '06:00:00', 60],
        ['Vinyasa Flow', 'Intermediate', '2026-03-26', '07:00:00', 60],
        ['Meditation', 'All Levels', '2026-03-27', '18:00:00', 45]
    ];

    $stmt = $conn->prepare("
        INSERT INTO classes (class_name, class_type, class_date, class_time, duration)
        VALUES (?, ?, ?, ?, ?)
    ");

    foreach ($classes as $c) {
        $stmt->execute($c);
    }

    echo "✅ Sample yoga classes added<br>";

    echo "<h3 style='color:green;'>🎉 Setup Complete! Your Yoga App is Ready 🚀</h3>";

} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>