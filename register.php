<?php
include "config/db.php";
$msg = "";

if(isset($_POST['register'])){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM students WHERE email='$email'");
    
    if($check->num_rows > 0){
        $msg = "Email already exists!";
    } else {
        $conn->query("INSERT INTO students(fullname, email, password)
                      VALUES('$fullname', '$email', '$password')");
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-5">

<div class="container col-md-4">
<h3 class="text-primary mb-3">Create Account</h3>

<?php if($msg): ?>
<div class="alert alert-danger"><?= $msg ?></div>
<?php endif; ?>

<form method="POST">
    <input name="fullname" class="form-control mb-2" placeholder="Full Name" required>

    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

    <button name="register" class="btn btn-primary w-100">Register</button>
</form>

</div>
</body>
</html>
