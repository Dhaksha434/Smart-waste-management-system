<?php
session_start();
if(!isset($_SESSION['userid'])){
    header("Location: CLogin.php");
    exit();
}
?>

<h2>Welcome <?php echo $_SESSION['userid']; ?></h2>

<nav>
<a href="upload_post.php">Upload Post</a> |
<a href="dashboard.php?type=pending">Pending</a> |
<a href="dashboard.php?type=collected">Collected Garbage</a> |
<a href="logout.php">Logout</a>
</nav>
<hr>
