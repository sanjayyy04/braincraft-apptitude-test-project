<?php
session_start();

// Destroy session and all variables
$_SESSION = [];
session_unset();

// Send cache control headers to prevent back button showing cached pages
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");

// Redirect to login page
header("Location: re-login.php");
exit;
?>

<script src="script2.js"></script>