<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="navbar">
    Waste Management - Admin Panel
</div>

<div class="sidebar">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_users.php">View Users</a>
    <a href="admin_collectors.php">View Collectors</a>
    <a href="admin_posts.php">View Posts</a>
    <a href="admin_logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="card">
        <h2>Welcome Admin</h2>
        <p>Manage users, collectors and posts from here.</p>
    </div>
</div>

</body>
</html>
