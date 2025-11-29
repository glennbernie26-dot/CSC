<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['submit'])){
    $type = $_POST['type'];
    $file = $_FILES['document']['name'];

    move_uploaded_file($_FILES['document']['tmp_name'], "uploads/".$file);

    $conn->query("
        INSERT INTO applications(student_id, scholarship_type, document)
        VALUES({$_SESSION['user_id']}, '$type', '$file')
    ");

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Apply</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-5">

<div class="container col-md-4">
<h3 class="mb-3">Apply for Scholarship</h3>

<form method="POST" enctype="multipart/form-data">
    <select name="type" class="form-control mb-2" required>
        <option>Academic Scholarship</option>
        <option>Financial Assistance</option>
        <option>Leadership Scholarship</option>
    </select>

    <input type="file" name="document" class="form-control mb-3" required>

    <button class="btn btn-primary w-100" name="submit">Submit</button>
</form>

</div>
</body>
</html>
