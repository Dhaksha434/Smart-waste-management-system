<?php
session_start();
include '../User/db.php';

$posts = mysqli_query($conn,"SELECT * FROM post WHERE Status=0");
?>

<h3>New Posts</h3>

<?php while($row=mysqli_fetch_assoc($posts)){ ?>

<div>
<img src="../uploads/<?php echo $row['PImage']; ?>" width="150"><br>
<?php echo $row['PTitle']; ?>

<form method="POST" action="Cupdate_status.php">
<input type="hidden" name="postid" value="<?php echo $row['PostId']; ?>">
<button name="request">Request</button>
</form>

</div>

<?php } ?>
