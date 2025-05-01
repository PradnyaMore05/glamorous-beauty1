<?php
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Handle Profile Pic
    $profile_pic = $_FILES['profile_pic']['name'];
    $profile_tmp = $_FILES['profile_pic']['tmp_name'];

    // Ensure uploads folder exists
    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Rename file to avoid weird characters and duplicates
    $extension = pathinfo($profile_pic, PATHINFO_EXTENSION);
    $new_filename = uniqid("IMG_", true) . "." . $extension;
    $target_file = $upload_dir . $new_filename;

    if (move_uploaded_file($profile_tmp, $target_file)) {
        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo "❌ Email already registered. Try logging in instead.";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (fullname, email, phone, password, profile_pic) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $fullname, $email, $phone, $password, $new_filename);

            if ($stmt->execute()) {
                header("Location: login.html");
                exit();
            } else {
                echo "❌ Error inserting data: " . $stmt->error;
            }
        }

        $check->close();
    } else {
        echo "❌ Failed to upload profile picture.";
    }
}
?>
