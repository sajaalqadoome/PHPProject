<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id=$_SESSION['user_id'];

require_once "./connect.php";
$db=new Database();
$conn=$db->conn;



$sql="SELECT first_name ,last_name ,email,password,created_at FROM users WHERE user_id = ? ";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "User not found!";
    exit();
}

$user = $result->fetch_assoc();

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    
    <!-- Your main stylesheet -->
    <link rel="stylesheet" href="./assets/css/style-prefix.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        .profile-container {
            max-width: 900px;
            margin: 60px auto;
            padding: 40px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        .profile-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .profile-avatar {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff6b6b, #ff8e8e);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 60px;
            margin-bottom: 20px;
        }
        .info-row {
            display: flex;
            padding: 18px 0;
            border-bottom: 1px solid #eee;
            font-size: 16px;
        }
        .info-label {
            font-weight: 600;
            width: 220px;
            color: #444;
        }
        .info-value {
            flex: 1;
            color: #222;
        }
        .actions {
            text-align: center;
            margin-top: 40px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            margin: 0 10px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-primary {
            background: #ff6b6b;
            color: white;
        }
        .btn-primary:hover {
            background: #ff5252;
        }
        .btn-logout {
            color: #ff6b6b;
            border: 2px solid #ff6b6b;
        }
        .btn-logout:hover {
            background: #ff6b6b;
            color: white;
        }
    </style>
</head>
<body>

    

    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <ion-icon name="person-outline"></ion-icon>
            </div>
            <h2>Welcome back,</h2>
            <p>Manage your account and personal information</p>
        </div>

        <div class="info-row">
            <span class="info-label">First Name</span>
        </div>

           <div class="info-row">
            <span class="info-label">Last Name</span>
        </div>

        <div class="info-row">
            <span class="info-label">Email Address:</span>
        </div>

        <div class="info-row">
            <span class="info-label">Phone Number:</span>
        </div>

        <div class="info-row">
            <span class="info-label">Address:</span>
        </div>

        <div class="info-row">
            <span class="info-label">Join Date:</span>
        </div>

        <div class="actions">
            <a href="edit-profile.php" class="btn btn-primary">Edit Profile</a>
        </div>
    </div>


    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>