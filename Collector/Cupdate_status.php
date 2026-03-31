<?php
session_start();
include '../User/db.php';

$cid = $_SESSION['collectorid'];

if(isset($_POST['request'])){
    $postid = $_POST['postid'];

    mysqli_query($conn,"UPDATE post 
                        SET Status=1,
                            CollectedBy='$cid'
                        WHERE PostId='$postid'");

    header("Location: new_posts.php");
}

if(isset($_POST['collect'])){
    $postid = $_POST['postid'];

    mysqli_query($conn,"UPDATE post SET Status=3 
                        WHERE PostId='$postid'");

    header("Location: requested.php");
}
?>
