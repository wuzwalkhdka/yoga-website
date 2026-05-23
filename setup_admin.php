<?php
/**
 * setup_admin.php
 * Run this ONCE in your browser to create the admin account.
 * URL: http://localhost:8888/yoga_website_fixed/setup_admin.php
 * Then DELETE this file for security.
 */

include 'db.php';

$admin_email    = 'admin@yogastudio.com';
$admin_password = 'admin123';
$admin_name     = 'Studio Admin';

try {
    // Check if admin already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$admin_email]);

    if ($check->rowCount() > 0) {
        echo "<p style='color:orange;font-family:sans-serif;'>⚠️ Admin already exists with email: <strong>{$admin_email}</strong></p>";
        echo "<p style='font-family:sans-serif;'>You can log in at <a href='login.php'>login.php</a> with:<br>
              Email: {$admin_email}<br>Password: {$admin_password}</p>";
    } else {
        $hashed = password_hash($admin_password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, phone, password, role) VALUES (?, ?, ?, ?, 'admin')");
        $stmt->execute([$admin_name, $admin_email, '0400000000', $hashed]);

        echo "<div style='font-family:sans-serif;background:#d4edda;padding:20px;border-radius:8px;max-width:400px;margin:50px auto;'>
              <h2>✅ Admin account created!</h2>
              <p><strong>Email:</strong> {$admin_email}</p>
              <p><strong>Password:</strong> {$admin_password}</p>
              <p><a href='login.php' style='background:#3e6f61;color:#fff;padding:10px 20px;border-radius:6px;text-decoration:none;'>Go to Login</a></p>
              <p style='color:#721c24;margin-top:15px;'><strong>⚠️ Delete this file (setup_admin.php) after use!</strong></p>
              </div>";
    }
} catch (PDOException $e) {
    echo "<p style='color:red;font-family:sans-serif;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
