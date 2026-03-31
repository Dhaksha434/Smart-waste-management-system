<?php
session_start();
include("db.php");

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$userid = $_SESSION['userid'];

/* ================= UPLOAD LOGIC ================= */

if (isset($_POST['submit'])) {

    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $pin = mysqli_real_escape_string($conn, $_POST['pin']);

    $full_address = $address . ", " . $city . " - " . $pin;

    if ($_FILES['image']['error'] == 0) {

        $image = addslashes(file_get_contents($_FILES['image']['tmp_name']));

        $insert = "INSERT INTO post 
                   (PImage, PTitle, PDescription, PAddress, UserId, Status, CollectedBy)
                   VALUES 
                   ('$image', '', '$description', '$full_address', '$userid', 0, '')";

        mysqli_query($conn, $insert);

        echo "<script>alert('Post Uploaded Successfully'); window.location='dashboard.php?page=posts';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>
<style>
body { font-family: Arial; margin:0; }
.navbar { background:#2c3e50; padding:15px; }
.navbar a { color:white; margin:15px; text-decoration:none; }
.container { display:flex; }
.sidebar { width:25%; background:#ecf0f1; padding:20px; }
.content { width:75%; padding:20px; }
.post-box { border:1px solid #ccc; padding:15px; margin-bottom:15px; }
</style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <a href="dashboard.php?page=home">Home</a>
    <a href="dashboard.php?page=posts">Your Posts</a>
    <a href="dashboard.php?page=upload">Upload New Post</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

<!-- SIDEBAR PROFILE -->
<div class="sidebar">

<?php
$userQuery = mysqli_query($conn, "SELECT * FROM userreg WHERE UserId='$userid'");
$user = mysqli_fetch_assoc($userQuery);

$countQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM post WHERE UserId='$userid'");
$count = mysqli_fetch_assoc($countQuery);
?>

<h3>Profile</h3>
<p><b>Name:</b> <?php echo $user['Name']; ?></p>
<p><b>Email:</b> <?php echo $user['Email']; ?></p>
<p><b>User ID:</b> <?php echo $user['UserId']; ?></p>
<p><b>Total Uploaded Posts:</b> <?php echo $count['total']; ?></p>

</div>

<!-- CONTENT -->
<div class="content">

<?php
$page = isset($_GET['page']) ? $_GET['page'] : "home";

/* ================= HOME ================= */

if($page == "home"){
    echo "<h2>Welcome to Waste Management System</h2>";
}

/* ================= YOUR POSTS ================= */

if($page == "posts"){

    $posts = mysqli_query($conn, "SELECT * FROM post WHERE UserId='$userid' ORDER BY PostId DESC");

    if(mysqli_num_rows($posts) > 0){

        while($row = mysqli_fetch_assoc($posts)){

            echo "<div class='post-box'>";

            echo "<img src='data:image/jpeg;base64," . base64_encode($row['PImage']) . "' width='200'><br><br>";

            echo "<b>Description:</b> ".$row['PDescription']."<br>";
            echo "<b>Address:</b> ".$row['PAddress']."<br>";

            echo "<b>Status:</b> ";

            if($row['Status'] == 0){
                echo "<span style='color:orange;'>Pending</span><br>";
            } else {
                echo "<span style='color:green;'>Collected</span><br>";
                echo "<b>Collected By:</b> ".$row['CollectedBy']."<br>";
            }

            echo "<b>Posted On:</b> ".$row['Time']."<br>";

            echo "</div>";
        }

    } else {
        echo "<p>No posts uploaded yet.</p>";
    }
}

/* ================= UPLOAD SECTION ================= */

if($page == "upload"){
?>

<h2>Upload Garbage Post</h2>

<form method="POST" enctype="multipart/form-data">
    Image:<br>
    <input type="file" name="image" required><br><br>

    Description:<br>
    <textarea name="description" required></textarea><br><br>

    Address:<br>
    <input type="text" name="address" required><br><br>

    City:<br>
    <input type="text" name="city" required><br><br>

    Pincode:<br>
    <input type="number" name="pin" required><br><br>

    <input type="submit" name="submit" value="Upload">
</form>

<?php
}
?>

</div>
</div>

</body>
</html>
