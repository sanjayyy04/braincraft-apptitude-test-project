<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" type="text/css" href="style2.css">
</head>
<body>
<div class="container">
    <h2>Welcome, Braincraft - Admin!</h2><hr>
    <a class="link2" href="contact_details.php">📄 View Contact Messages</a><br>
    <a class="link3" href="admin_logout.php">🚪 Logout</a>
</div>
</body>
</html>

