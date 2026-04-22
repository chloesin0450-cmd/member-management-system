<?php
session_start();
include "config.php";

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_FILES['profile_pic'])) {

    $file = $_FILES['profile_pic'];

    $fileName = $file['name'];
    $tmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $error = $file['error'];

    // allowed types
    $allowed = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        die("Only JPG, JPEG, PNG allowed.");
    }

    // 2MB limit
    if ($fileSize > 2 * 1024 * 1024) {
        die("File too large (max 2MB).");
    }

    if ($error === 0) {

        // unique name
        $newName = uniqid("IMG_", true) . "." . $ext;

        // ✅ FIXED FOLDER (IMPORTANT)
        $uploadDir = __DIR__ . "/upload/";
        $uploadPath = $uploadDir . $newName;

        // ensure folder exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (move_uploaded_file($tmpName, $uploadPath)) {

            $userId = $_SESSION['id'];

            // get old image
            $stmt = $conn->prepare("SELECT profile_pic FROM users WHERE id=?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $old = $stmt->get_result()->fetch_assoc();

            // delete old file
            if (!empty($old['profile_pic'])) {
                $oldFile = $uploadDir . $old['profile_pic'];
                if (file_exists($oldFile)) {
                    unlink($oldFile);
                }
            }

            // update DB
            $update = $conn->prepare("UPDATE users SET profile_pic=? WHERE id=?");
            $update->bind_param("si", $newName, $userId);
            $update->execute();

            header("Location: dashboard.php");
            exit();

        } else {
            echo "Upload failed (check folder permission)";
            print_r(error_get_last());
        }

    } else {
        echo "File upload error.";
    }
}
?>