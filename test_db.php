<?php
echo "<h1>🧘‍♀️ Yoga Studio Database Check</h1>";

try {
    include 'db.php';

    echo "<p style='color: green;'>✓ Connected to Yoga Database successfully</p>";

    // Check users table
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    if ($result->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Members table is ready</p>";
    } else {
        echo "<p style='color: red;'>✗ Members table missing</p>";
    }

    // Check classes table
    $result = $conn->query("SHOW TABLES LIKE 'classes'");
    if ($result->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Yoga Sessions table is ready</p>";
    } else {
        echo "<p style='color: orange;'>! Yoga Sessions table not created yet</p>";
    }

} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Connection failed: " . $e->getMessage() . "</p>";
}
?>