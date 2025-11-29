<?php
header("Location: ../login.php");

$admin = $conn->query("SELECT * FROM admin WHERE email='$email'");

?>
