<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us - Yoga Studio</title>

<link rel="stylesheet" href="style.css">

<style>
.contact-container {
    max-width: 800px;
    margin: 2rem auto;
    padding: 0 20px;
}

.contact-form {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.form-group { margin-bottom: 1.5rem; }

.form-control {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 5px;
}

textarea.form-control { min-height: 150px; }

.btn {
    background: #2ecc71;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 5px;
    cursor: pointer;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    padding: 1rem;
    margin-bottom: 1rem;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    padding: 1rem;
    margin-bottom: 1rem;
}

.contact-info {
    background: #f8f9fa;
    padding: 1.5rem;
    margin-top: 2rem;
}
</style>
</head>

<body>

<!-- HEADER -->
<header>
<h1>Yoga Studio 🧘‍♀️</h1>
<p>Find balance, peace, and wellness through yoga.</p>

<nav>
<a href="index.html">Home</a> |
<a href="about.html">About</a> |
<a href="schedule.html">Schedule</a> |
<a href="register_member.php">Join Now</a> |
<a href="register_trainer.php">Become Instructor</a> |
<a href="membership_plans.html">Plans</a> |
<a href="contact.php">Contact</a> |
<a href="login.php">Login</a>
</nav>
</header>

<!-- CONTACT -->
<div class="contact-container">

<h2>Contact Us 🌿</h2>
<p>Have questions about yoga classes or wellness programs? Send us a message.</p>

<?php if (isset($_SESSION['success'])): ?>
<div class="alert-success">
<?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
</div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<div class="alert-error">
<?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
</div>
<?php endif; ?>

<div class="contact-form">
<form method="POST" action="send_message.php">

<div class="form-group">
<label>Full Name *</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="form-group">
<label>Email *</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="form-group">
<label>Subject *</label>
<input type="text" name="subject" class="form-control" required>
</div>

<div class="form-group">
<label>Message *</label>
<textarea name="message" class="form-control" required></textarea>
</div>

<button type="submit" class="btn">Send Message</button>

</form>
</div>

<!-- CONTACT INFO -->
<div class="contact-info">
<h3>Other Ways to Reach Us</h3>

<p><strong>Phone:</strong> +61 400 123 456</p>
<p><strong>Email:</strong> info@yogastudio.com</p>
<p><strong>Location:</strong> Sydney, Australia</p>
<p><strong>Hours:</strong> Mon-Fri: 6 AM - 9 PM | Weekend: 7 AM - 7 PM</p>
</div>

<!-- MAP -->
<div class="contact-map">
<iframe 
src="https://www.google.com/maps?q=Sydney+Australia&output=embed"
width="100%" height="300" style="border:0;">
</iframe>
</div>

</div>

<!-- FOOTER -->
<footer>
<p>&copy; <?php echo date("Y"); ?> Yoga Studio. All rights reserved.</p>
</footer>

</body>
</html>