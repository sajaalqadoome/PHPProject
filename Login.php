<?php
session_start();
require_once "./connect.php";
$db=new Database();
$conn=$db->conn;

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT user_id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $error = " This email is not registered";
    }
     else {
        $user = $result->fetch_assoc();
    if ($password === $user['password']) {  
       
        header("Location:products.php
        ");
        exit;
    } else {
        $error = "Incorrect email or password";
    }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Login</title>
</head>
<body>
    <div class="container" id="signup">
       
    <h1 class="form-title">Login</h1>
    <form method="post" action="">

   <?php if (!empty($error)): ?>
        <div class="error-msg"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="success-msg"><?= $success ?></div>
    <?php endif; ?>

<!--email-->
<div class="input-group">
<i class="fas fa-envelope"></i>
<input type="email" name="email"id="email" placeholder="email" required>
<label for="email">email</label>
</div>
<!--email-->

<!--password-->
<div class="input-group">
<i class="fas fa-lock"></i>
<input type="password" name="password"id="password" placeholder="password" required maxlength="8">
<label for="password">password</label>
</div>
<!--password-->

<button type="submit" name="submit" id="submit">Login</button>
<a href="SignUp.php">SignUp</a>


    </form>
</div>
</body>
</html>