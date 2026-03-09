<?php
session_start();
include 'db.php';
$errors=[];

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $res = mysqli_query($conn,"SELECT * FROM users WHERE username='$username' AND password='$password' LIMIT 1");

    if(mysqli_num_rows($res) == 1){
        $user = mysqli_fetch_assoc($res);

        // ✅ Set all session variables safely
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_id'] = $user['id']; // <---- THIS ENSURES user_id EXISTS

        // Redirect based on role
        if($user['role']=='admin') header("Location: admin_dashboard.php");
        if($user['role']=='agent') header("Location: agent_dashboard.php");
        if($user['role']=='user') header("Location: user_dashboard.php");
        exit;
    } else {
        $errors[] = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Salama Coach Login</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body{
    background:linear-gradient(135deg,#4CAF50,#8B4513,#FFD700,#FF0000);
    height:100vh;display:flex;justify-content:center;align-items:center;font-family:Arial;
}
.login-container{
    background:rgba(255,255,255,0.95);
    padding:30px;border-radius:15px;width:400px;text-align:center;
    box-shadow:0px 10px 25px rgba(0,0,0,0.3);
}
.login-container img{width:100%;border-radius:10px;margin-bottom:20px;}
</style>
</head>
<body>
<div class="login-container">
    <img src="bus_image.jpg" alt="Salama Coach Bus">
    <h3 class="mb-3">Salama Coach Login</h3>
    <?php if(!empty($errors)): ?>
        <div class="alert alert-danger"><?= implode('<br>', $errors) ?></div>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    </form>
    <div class="mt-3">
        <a href="signup.php">Sign Up</a> | <a href="forgot_password.php">Forgot Password?</a>
    </div>
    <div class="mt-2 text-muted" style="font-size:0.85em;">
    </div>
</div>
</body>
</html>
