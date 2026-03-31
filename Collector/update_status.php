<?php
session_start();
include 'db.php';

if(!isset($_SESSION['collectorid'])){
    header("Location: CLogin.php");
    exit();
}

$cid = $_SESSION['collectorid'];

if(isset($_POST['accept'])){
    $postid = $_POST['postid'];

    mysqli_query($conn,"UPDATE post 
                        SET Status=2,
                            CollectedBy='$cid'
                        WHERE PostId='$postid'");

    header("Location: pending.php");
}

if(isset($_POST['reject'])){
    $postid = $_POST['postid'];

    mysqli_query($conn,"UPDATE post 
                        SET Status=-1
                        WHERE PostId='$postid'");

    header("Location: notifications.php");
}
?>
