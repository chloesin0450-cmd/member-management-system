<?php
include_once "config.php";
session_start();

// check login
if(!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// determine which ID to edit
if(isset($_GET['id']) && $_SESSION['isAdmin']) {
    // admin can edit anyone
    $id = $_GET['id'];
} else {
    // normal user → only own profile
    $id = $_SESSION['id'];
}

// fetch user data
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// If user doesn't exist
if(!$user) {
    header("Location: dashboard.php");
    exit();
}

$update_success = false;

// update logic
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    
    // Validate email format
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } else {
        $update = $conn->prepare("UPDATE users SET username=?, email=? WHERE id=?");
        $update->bind_param("ssi", $username, $email, $id);
        
        if($update->execute()) {
            $update_success = true;
            // Update session username if user edited their own profile
            if($id == $_SESSION['id']) {
                $_SESSION['username'] = $username;
            }
            // Refresh user data after update
            $user['username'] = $username;
            $user['email'] = $email;
        } else {
            $error = "Update failed: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php include "header.php"; ?>

<div class="container mt-4">
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card shadow">
<div class="card-header bg-primary text-white">
    <h4 class="mb-0"><i class="fas fa-user-edit"></i> Edit Profile</h4>
</div>
<div class="card-body">

<?php if(isset($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label class="form-label"><i class="fas fa-user"></i> Username</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">
        <i class="fas fa-save"></i> Update Profile
    </button>
    
    <a href="dashboard.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</form>

</div>
</div>
</div>
</div>
</div>

<?php if($update_success): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Profile Updated!',
        text: 'Your changes have been saved successfully.',
        timer: 1500,
        showConfirmButton: false
    }).then(() => {
        window.location.href = 'dashboard.php?update=success';
    });
</script>
<?php endif; ?>

</body>
</html>