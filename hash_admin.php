<?php
// Generate secure password for Yoga Studio Admin

$password = "yogaadmin123"; // change if needed

echo "<h2>Yoga Studio Admin Password Hash 🔐</h2>";
echo "<p><strong>Password:</strong> " . $password . "</p>";
echo "<p><strong>Hashed Value:</strong></p>";
echo "<textarea rows='4' cols='80'>" . password_hash($password, PASSWORD_BCRYPT) . "</textarea>";
?>