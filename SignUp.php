<?php
session_start();
require_once "./connect.php";

$db=new Database();
$conn=$db->conn;

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $phone = trim($_POST['phone']);
    $role = ""; 
 

    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_password) || empty($phone)) {
        $error = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address";
    } 
elseif (!preg_match('/^[A-Z].{7,}$/', $password)) {
    $error = "Password must start with a capital letter and be at least 8 characters long";
}
    elseif ($password !== $confirm_password) {
        $error = " Password and confirm password do not match";
    } else {
       
      $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? OR phone = ?");
        $stmt->bind_param("ss", $email, $phone);
        $stmt->execute();
        $result = $stmt->get_result();   
       
        if ($result->num_rows > 0) {
            $error = " This phone OR Email is already registered";
        } else {
          

            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, role, phone) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $first_name, $last_name, $email, $password,$role, $phone);

            if ($stmt->execute()) {
                $success = " Account created successfully. You can login now";
            } else {
                $error = "Something went wrong. Please try again";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
<form method="post" action="">
    <?php if (!empty($error)): ?>
        <div class="error-msg"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="success-msg"><?= $success ?></div>
    <?php endif; ?>

    <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" name="first_name" placeholder="First Name" required>
        <label for="first_name">First Name</label>
    </div>

    <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" name="last_name" placeholder="Last Name" required>
        <label for="last_name">Last Name</label>
    </div>

    <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Email" required>
        <label for="email">Email</label>
    </div>

    <div class="input-group">
        <i class="fas fa-phone"></i>
        <input type="text" name="phone" placeholder="Phone" maxlength="10" required>
        <label for="phone">Phone</label>
    </div>

    <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Password" maxlength="8" required>
        <label for="password">Password</label>
    </div>

    <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="confirm_password" placeholder="Confirm Password"  maxlength="8" required>
        <label for="confirm_password">Confirm Password</label>
    </div>

    <button type="submit">Sign Up</button>
  <a href="Login.php">Login</a>
</form>
    

</body>
</html>