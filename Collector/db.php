<?php
$host = "localhost";
$user = "root";
$password = "Dadmin@123";
$database = "waste_mgt";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
