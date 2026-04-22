<?php
include_once "config.php";
session_start();

// Check if user is logged in AND is admin
if(!isset($_SESSION['id']) || !isset($_SESSION['isAdmin']) || !$_SESSION['isAdmin']) {
    header("Location: dashboard.php");
    exit();
}

// Check if ID is provided and is numeric
if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    
    // Optional: Prevent admin from deleting themselves
    if($id == $_SESSION['id']) {
        header("Location: dashboard.php?delete=self_error");
        exit();
    }
    
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()) {
        header("Location: dashboard.php?delete=success");
    } else {
        header("Location: dashboard.php?delete=error");
    }
    exit();
} else {
    // No ID provided
    header("Location: dashboard.php");
    exit();
}
?>