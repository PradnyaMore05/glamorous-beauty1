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
    <title>User Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 30px;
            background: linear-gradient(135deg,rgb(246, 101, 195) 0%,rgb(253, 133, 215) 100%);
        }
        .profile-box {
            max-width: 850px;
            background: #ffffff;
            padding: 50px;
            border-radius: 25px;
            margin: auto;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        h1 {
            color: #ff5e57;
            margin-bottom: 10px;
            font-size: 36px;
        }
        h3.section-title {
            color: #333;
            text-align: left;
            margin-top: 50px;
            font-size: 24px;
            border-bottom: 2px solid #ff5e57;
            padding-bottom: 10px;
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
            margin: 20px 10px 10px 10px;
            display: inline-block;
            transition: 0.3s ease;
        }
        .btn:hover {
            background: #e84a45;
        }
        .btn.secondary { background: #007bff; }
        .btn.secondary:hover { background: #0056b3; }
        .btn.dark { background: #333; }
        .btn.dark:hover { background: #000; }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        .card {
            background: #fafafa;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: transform 0.3s;
            text-align: center;
        }
        .card:hover {
            transform: translateY(-8px);
        }
        .card-icon {
            font-size: 32px;
            color: #ff5e57;
            margin-bottom: 10px;
        }
        .card p {
            margin: 5px 0;
            color: #555;
        }
    </style>
</head>
<body>

    <div class="profile-box">
        <h1>Welcome, <?php echo htmlspecialchars($user['fullname']); ?> 👋</h1>

        <div class="info">
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
        </div>

        <a href="dashboard.php" class="btn">Dashboard</a>
        <a href="edit_profile.php" class="btn secondary">Edit Profile</a>
        <a href="logout.php" class="btn dark">Logout</a>

        <h3 class="section-title">💎 Services You've Used</h3>
        <div class="card-grid">
            <div class="card">
                <div class="card-icon">💆‍♀️</div>
                <p><strong>Facial Glow Treatment</strong></p>
                <p>12th March 2025</p>
            </div>
            <div class="card">
                <div class="card-icon">💄</div>
                <p><strong>Bridal Makeup</strong></p>
                <p>2nd Feb 2025</p>
            </div>
            <div class="card">
                <div class="card-icon">💇‍♀️</div>
                <p><strong>Hair Spa</strong></p>
                <p>15th Jan 2025</p>
            </div>
        </div>

        <h3 class="section-title">💳 Payment History</h3>
        <div class="card-grid">
            <div class="card">
                <div class="card-icon">✅</div>
                <p>₹2500 - Bridal Makeup</p>
                <p>Paid via UPI on 2nd Feb 2025</p>
            </div>
            <div class="card">
                <div class="card-icon">✅</div>
                <p>₹800 - Hair Spa</p>
                <p>Paid via Card on 15th Jan 2025</p>
            </div>
            <div class="card">
                <div class="card-icon">✅</div>
                <p>₹1200 - Facial</p>
                <p>Paid via Cash on 12th March 2025</p>
            </div>
        </div>

    </div>

</body>
</html>
