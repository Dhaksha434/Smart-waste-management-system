<?php
session_start();
session_destroy();
header("Location: CLogin.php");
exit();
?>
