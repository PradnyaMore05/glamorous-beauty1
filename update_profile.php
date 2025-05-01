<?php
session_start();
include 'db_config.php';

$email = $_SESSION['user'];

// Handle file upload
if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
    $targetDir = "uploads/";
    $fileName = "profile_" . md5($email) . ".jpg";
    $targetFilePath = $targetDir . $fileName;

    move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFilePath);
}

// Update other user details if needed
// $stmt = $conn->prepare("UPDATE users SET fullname = ?, phone = ?, address = ? WHERE email = ?");
// $stmt->bind_param("ssss", $_POST['fullname'], $_POST['phone'], $_POST['address'], $email);
// $stmt->execute();

header("Location: profile.php");
exit();
?>
