<?php
session_start();
include 'db.php';

if(!isset($_SESSION['userid'])){
    header("Location: Login.php");
    exit();
}

$uid = $_SESSION['userid'];
$type = isset($_GET['type']) ? $_GET['type'] : 'pending';

if($type == "collected"){
    $result = mysqli_query($conn,"SELECT * FROM post 
                                  WHERE UserId='$uid' AND Status=3");
}else{
    $result = mysqli_query($conn,"SELECT * FROM post 
                                  WHERE UserId='$uid' AND Status IN (0,1,2)");
}
?>

<h3><?php echo ucfirst($type); ?> Posts</h3>

<?php
while($row=mysqli_fetch_assoc($result)){
?>

<div style="border:1px solid #ccc;padding:15px;margin:10px;">

<img src="../uploads/<?php echo $row['PImage']; ?>" width="150"><br>

Post ID: <?php echo $row['PostId']; ?><br>
Title: <?php echo $row['PTitle']; ?><br>

Status:
<?php
if($row['Status']==0) echo "Waiting for Collector";
if($row['Status']==1) echo "Collector Requested";
if($row['Status']==2) echo "Accepted";
if($row['Status']==3) echo "Collected";
?>

<?php
if($row['Status']==1){
?>
<form method="POST" action="update_status.php">
<input type="hidden" name="postid" value="<?php echo $row['PostId']; ?>">
<button name="accept">Accept</button>
</form>
<?php } ?>

</div>

<?php } ?>
