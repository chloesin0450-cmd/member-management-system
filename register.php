<?php
include_once "config.php";
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container mt-5 col-md-4">

<h3>Register</h3>

<form method="POST">

<input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

<button class="btn btn-primary w-100">Register</button>

</form>

<?php

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // check email
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0) {
        echo "<script>
            Swal.fire('Error','Email already exists','error');
        </script>";
    } else {

        // default user = 0 (NORMAL USER)
        $isAdmin = 0;

        $stmt = $conn->prepare("INSERT INTO users (username,email,password,isAdmin) VALUES (?,?,?,?)");
        $stmt->bind_param("sssi", $username, $email, $password, $isAdmin);

        if($stmt->execute()) {
            echo "<script>
                Swal.fire({
                    icon:'success',
                    title:'Registered!',
                    timer:1500,
                    showConfirmButton:false
                }).then(()=> {
                    window.location='login.php';
                });
            </script>";
        }
    }
}
?>

</div>
</body>
</html>