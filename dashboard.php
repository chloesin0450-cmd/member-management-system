<?php
include_once "config.php";
session_start();

if(!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

// Check for delete/update messages
$delete_status = isset($_GET['delete']) ? $_GET['delete'] : null;
$update_status = isset($_GET['update']) ? $_GET['update'] : null;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php include "header.php"; ?>

<div class="container mt-4">

<!-- SweetAlert2 Popups -->
<?php if($delete_status == 'success'): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Deleted!',
        text: 'User has been removed successfully.',
        timer: 1500,
        showConfirmButton: false
    });
</script>
<?php endif; ?>

<?php if($delete_status == 'error'): ?>
<script>
    Swal.fire('Error', 'Failed to delete user.', 'error');
</script>
<?php endif; ?>

<?php if($update_status == 'success'): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Updated!',
        text: 'Profile updated successfully.',
        timer: 1500,
        showConfirmButton: false
    });
</script>
<?php endif; ?>

<div class="card shadow">
<div class="card-header bg-primary text-white">
    <h4 class="mb-0"><i class="fas fa-users"></i> User List</h4>
</div>
<div class="card-body">

<div class="table-responsive">
<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Profile</th>
    <th>Username</th>
    <th>Email</th>
    <th>Role</th>
    <?php if(isset($_SESSION['isAdmin']) && $_SESSION['isAdmin']) { ?>
    <th>Control</th>
    <?php } ?>
</tr>
</thead>

<tbody>

<?php
if (isset($_SESSION['isAdmin']) && $_SESSION['isAdmin']) {
    $stmt = $conn->prepare("SELECT * FROM users");
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
    $stmt->bind_param("i", $_SESSION['id']);
    $stmt->execute();
    $result = $stmt->get_result();
}

$counter = 1;
while($row = $result->fetch_assoc()) {
    $role = $row['isAdmin'] ? "Admin" : "User";
    $roleClass = $row['isAdmin'] ? "bg-danger" : "bg-success";
    // FIXED: Build the correct image path
    $imgPath = "upload/" . $row['profile_pic'];
?>

<tr>
    <td><?= $counter++ ?></td>
    <td class="text-center">
        <?php if(!empty($row['profile_pic']) && file_exists($imgPath)): ?>
            <img src="<?= $imgPath ?>" alt="Profile" style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%;">
        <?php else: ?>
            <i class="fas fa-user-circle fa-2x text-secondary"></i>
        <?php endif; ?>
    </td>
    <td><?= htmlspecialchars($row['username']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><span class="badge <?= $roleClass ?>"><?= $role ?></span></td>

    <?php if(isset($_SESSION['isAdmin']) && $_SESSION['isAdmin']) { ?>
    <td>
        <a href="edit-profile.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
            <i class="fas fa-edit"></i> Edit
        </a>
        <a href="javascript:void(0);" onclick="confirmDelete(<?= $row['id'] ?>, '<?= htmlspecialchars($row['username']) ?>')" class="btn btn-danger btn-sm">
            <i class="fas fa-trash"></i> Delete
        </a>
    </td>
    <?php } ?>
</tr>

<?php } ?>

</tbody>
</table>
</div>

</div>
</div>
</div>

<script>
function confirmDelete(userId, username) {
    Swal.fire({
        title: 'Delete User?',
        html: `Are you sure you want to delete <strong>${username}</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `delete.php?id=${userId}`;
        }
    });
}
</script>

</body>
</html>