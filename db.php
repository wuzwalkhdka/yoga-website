<?php
// db.php - Yoga Studio Database Connection
// Configured for MAMP on macOS/Windows

$host     = "localhost";
$port     = "8889";          // MAMP default MySQL port
$dbname   = "yoga_db";
$username = "root";
$password = "root";          // MAMP default password (macOS). Use "" for Windows MAMP.

// Try MAMP socket first (macOS), then TCP with port 8889
$dsn_options = [
    // Option 1: MAMP macOS socket
    "mysql:unix_socket=/Applications/MAMP/tmp/mysql/mysql.sock;dbname={$dbname};charset=utf8mb4",
    // Option 2: TCP with MAMP port 8889
    "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
    // Option 3: Standard port 3306 (if MAMP is set to standard ports)
    "mysql:host={$host};port=3306;dbname={$dbname};charset=utf8mb4",
];

$conn = null;
foreach ($dsn_options as $dsn) {
    try {
        $conn = new PDO($dsn, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        break; // Connection succeeded, stop trying
    } catch (PDOException $e) {
        $conn = null; // Try next option
    }
}

if ($conn === null) {
    // All connection attempts failed — show a helpful error
    die("
    <div style='font-family:sans-serif;background:#fff3cd;border:1px solid #ffc107;
                padding:20px;margin:20px;border-radius:8px;'>
    <h2>⚠️ Database Connection Failed</h2>
    <p>Could not connect to MySQL. Please check:</p>
    <ol>
        <li>MAMP is running (both Apache and MySQL green)</li>
        <li>Database <strong>yoga_db</strong> exists in phpMyAdmin</li>
        <li>MySQL port in MAMP Preferences (usually 8889 or 3306)</li>
        <li>Update the <code>\$password</code> in <strong>db.php</strong> if needed<br>
            &nbsp;&nbsp;&mdash; macOS MAMP default: <code>root</code><br>
            &nbsp;&nbsp;&mdash; Windows MAMP default: <code>\"\"</code> (empty)</li>
    </ol>
    <p>phpMyAdmin: <a href='http://localhost:8888/phpMyAdmin'>http://localhost:8888/phpMyAdmin</a></p>
    </div>");
}
?>
