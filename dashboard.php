<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

$email = $_SESSION['user'];
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 30px;
            background: linear-gradient(to right, #ffecd2, #fcb69f);
        }
        .dashboard-box {
            max-width: 900px;
            background: #fff;
            padding: 50px;
            border-radius: 20px;
            margin: auto;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        h1 {
            color: #ff5e57;
            text-align: center;
            font-size: 36px;
        }
        .info {
            margin-top: 20px;
            font-size: 17px;
            color: #555;
        }
        .info p {
            margin: 8px 0;
        }
        .btn {
            padding: 12px 25px;
            background: #ff5e57;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            display: inline-block;
            margin: 10px 5px;
        }
        .btn:hover {
            background: #e84a45;
        }
        .section {
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <div class="dashboard-box">
        <h1>Hello, <?php echo htmlspecialchars($user['fullname']); ?> 🎉</h1>

        <div class="info">
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
        </div>

        <div class="section">
            <a href="profile.php" class="btn">View Profile</a>
            <a href="edit_profile.php" class="btn">Edit Profile</a>
            <a href="logout.php" class="btn">Logout</a>
        </div>

        <div class="section">
            <h2>🎯 Dashboard Overview</h2>
            <p>Welcome to your dashboard. Here you can manage your appointments, view your services, and update your information. New features coming soon!</p>
        </div>
    </div>

</body>
</html>
