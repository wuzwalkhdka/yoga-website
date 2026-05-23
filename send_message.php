<?php
session_start();

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    $errors = [];

    // Validation
    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }

    if (empty($subject)) {
        $errors[] = "Subject is required.";
    }

    if (empty($message)) {
        $errors[] = "Message is required.";
    }

    if (empty($errors)) {
        try {

            // Create table if not exists
            $conn->exec("
                CREATE TABLE IF NOT EXISTS contact_messages (
                    id INT PRIMARY KEY AUTO_INCREMENT,
                    name VARCHAR(255),
                    email VARCHAR(255),
                    subject VARCHAR(255),
                    message TEXT,
                    status ENUM('pending','read') DEFAULT 'pending',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");

            // Insert message
            $stmt = $conn->prepare("
                INSERT INTO contact_messages (name, email, subject, message)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$name, $email, $subject, $message]);

            // Success message (Yoga style 🌿)
            $_SESSION['success'] = "Thank you for reaching out 🌿 We will connect with you soon.";

        } catch(PDOException $e) {
            $_SESSION['error'] = "Something went wrong. Please try again.";
            $_SESSION['form_data'] = $_POST;
        }

    } else {
        $_SESSION['error'] = implode("<br>", $errors);
        $_SESSION['form_data'] = $_POST;
    }

    header("Location: contact.php");
    exit();

} else {
    header("Location: contact.php");
    exit();
}
?>