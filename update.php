<?php
include "../config/db.php";

$id = $_GET['id'];
$st = $_GET['st'];

$conn->query("UPDATE applications SET status='$st' WHERE id=$id");

header("Location: index.php");
?>
