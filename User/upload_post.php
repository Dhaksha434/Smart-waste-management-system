<?php
session_start();
include 'db.php';

if(!isset($_SESSION['userid'])){
    header("Location: Login.php");
    exit();
}

function generatePostId($conn){
    do{
        $random = rand(100000,999999);
        $postid = "Pst".$random;
        $check = mysqli_query($conn,"SELECT PostId FROM post WHERE PostId='$postid'");
    }while(mysqli_num_rows($check)>0);
    return $postid;
}

if(isset($_POST['submit'])){

    $postid = generatePostId($conn);

    $title = $_POST['title'];
    $description = $_POST['description'];
    $address = $_POST['address'];

    $img = time()."_".$_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp,"../uploads/".$img);

    mysqli_query($conn,"INSERT INTO post
    (PostId,PImage,PTitle,PDescription,PAddress,UserId,Status,CollectedBy)
    VALUES
    ('$postid','$img','$title','$description','$address','".$_SESSION['userid']."',0,'')");

    header("Location: dashboard1.php");
}
?>
