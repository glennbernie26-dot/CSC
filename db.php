<?php
$conn = new mysqli("localhost", "root", "", "scholarhub_db");

if($conn->connect_error){
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
