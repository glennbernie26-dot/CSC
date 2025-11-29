<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$apps = $conn->query("
    SELECT applications.*, students.fullname
    FROM applications 
    JOIN students ON students.id = applications.student_id
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-5">

<div class="container">
<h2 class="mb-4">Admin Dashboard</h2>

<table class="table table-bordered">
<tr>
    <th>Name</th>
    <th>Scholarship</th>
    <th>Document</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($a = $apps->fetch_assoc()): ?>
<tr>
    <td><?= $a['fullname'] ?></td>
    <td><?= $a['scholarship_type'] ?></td>
    <td><a href="../uploads/<?= $a['document'] ?>" target="_blank">View File</a></td>
    <td><?= $a['status'] ?></td>
    <td>
        <a href="update.php?id=<?= $a['id'] ?>&st=Approved" class="btn btn-success btn-sm">Approve</a>
        <a href="update.php?id=<?= $a['id'] ?>&st=Rejected" class="btn btn-danger btn-sm">Reject</a>
    </td>
</tr>
<?php endwhile; ?>

</table>
</div>

</body>
</html>
