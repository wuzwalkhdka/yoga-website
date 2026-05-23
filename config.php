<?php
// config.php - Yoga Studio Configuration

// Adjust this to match your MAMP folder name
define('SITE_NAME', 'Yoga Studio');
define('SITE_URL', 'http://localhost:8888/yoga_website_fixed');

require_once 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn()  { return isset($_SESSION['user_id']); }
function isAdmin()     { return isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; }
function isTrainer()   { return isset($_SESSION['role']) && $_SESSION['role'] === 'trainer'; }
function isMember()    { return isset($_SESSION['role']) && $_SESSION['role'] === 'member'; }

function redirect($url) { header("Location: $url"); exit(); }
function sanitize($input) { return htmlspecialchars(strip_tags(trim($input))); }
?>
