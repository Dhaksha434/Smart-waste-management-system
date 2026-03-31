<?php
include '../db.php';
$result = mysqli_query($conn, "SELECT * FROM collectreg");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Collectors</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="navbar">Admin Panel</div>

<div class="sidebar">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_users.php">View Users</a>
    <a href="admin_collectors.php">View Collectors</a>
    <a href="admin_posts.php">View Posts</a>
    <a href="admin_logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="card">
        <h2>Registered Collectors</h2>

        <table>
            <tr>
                <th>Collector ID</th>
                <th>Name</th>
                <th>Email</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['collectorid']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                </tr>
            <?php } ?>

        </table>
    </div>
</div>

</body>
</html>
