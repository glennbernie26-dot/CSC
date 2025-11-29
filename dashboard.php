<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];
$apps = $conn->query("SELECT * FROM applications WHERE student_id=$uid");
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-5">

<div class="container">
<h2 class="mb-4">Student Dashboard</h2>

<a href="apply.php" class="btn btn-success mb-3">Apply for Scholarship</a>

<table class="table table-bordered">
<tr>
    <th>Scholarship</th>
    <th>Document</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php while($a = $apps->fetch_assoc()): ?>
<tr>
    <td><?= $a['scholarship_type'] ?></td>
    <td><?= $a['document'] ?></td>
    <td><?= $a['status'] ?></td>
    <td><?= $a['submitted_at'] ?></td>
</tr>
<?php endwhile; ?>

</table>
</div>

</body>
</html>
