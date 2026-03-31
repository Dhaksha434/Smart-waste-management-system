<?php
session_start();
include 'db.php';

if(isset($_POST['accept'])){
    $postid = $_POST['postid'];

    mysqli_query($conn,"UPDATE post SET Status=2 WHERE PostId='$postid'");

    header("Location: dashboard1.php?page=posts&type=pending");
}
?>
