<?php
session_start();
include "config.php";

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

$userId = $_SESSION['id'];

$stmt = $conn->prepare("SELECT username, email, profile_pic, isAdmin FROM users WHERE id=?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h2>My Profile</h2>

<?php
$imgPath = "uploads/profile/" . $user['profile_pic'];
?>

<img id="preview" src="<?php echo (!empty($user['profile_pic']) && file_exists($imgPath)) 
    ? $imgPath 
    : "https://via.placeholder.com/150"; ?>" 
    width="150" height="150" style="border-radius:50%;">

<hr>

<form action="upload_profile_pic.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="profile_pic" id="profile_pic" required onchange="previewImage(this);">
    <button type="submit">Upload</button>
</form>

<hr>

<p>Username: <?php echo $user['username']; ?></p>
<p>Email: <?php echo $user['email']; ?></p>

</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Auto redirect to dashboard after upload
if (window.location.search.includes('upload=success')) {
    setTimeout(function() {
        window.location.href = 'dashboard.php';
    }, 1500);
}
</script>

</body>
</html>