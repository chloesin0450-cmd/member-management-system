<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
    <a class="navbar-brand" href="dashboard.php">Member System</a>

    <div class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto">

            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
            </li>

            <?php if(isset($_SESSION['isAdmin']) && $_SESSION['isAdmin']) { ?>
            <li class="nav-item">
                <a class="nav-link" href="#">Admin Panel</a>
            </li>
            <?php } ?>

        </ul>

        <span class="text-white me-3">
            <?php echo $_SESSION['username']; ?>
        </span>

        <!-- Add this before the logout button -->
    <a href="profile.php" class="btn btn-info btn-sm me-2">
        <i class="fas fa-user-circle"></i> My Profile
    </a>

        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</div>
</nav>