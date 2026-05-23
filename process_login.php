<?php
// process_login.php — now delegates to login.php
// Kept for backwards compatibility if anything links to it
session_start();
header("Location: login.php");
exit();
?>
