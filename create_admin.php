<?php
include_once "config.php";

// Default admin credentials
$username = "admin";
$email = "admin@example.com";
$password = password_hash("admin123", PASSWORD_DEFAULT); // Password: admin123
$isAdmin = 1;

// Check if admin already exists
$check = $conn->prepare("SELECT id FROM users WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if($result->num_rows > 0) {
    echo "Admin user already exists!<br>";
    echo "Username: admin<br>";
    echo "Password: admin123";
} else {
    // Insert admin user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, isAdmin) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $username, $email, $password, $isAdmin);
    
    if($stmt->execute()) {
        echo "Admin user created successfully!<br><br>";
        echo "<strong>Login Credentials:</strong><br>";
        echo "Username: admin<br>";
        echo "Password: admin123<br><br>";
        echo "<a href='login.php'>Go to Login Page</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>