<?php
session_start();
include 'db.php';
$errors=[]; $success='';

if(isset($_POST['reset'])){
    $username=$_POST['username'];
    $new_password=$_POST['new_password'];
    $res=mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($res)==1){
        mysqli_query($conn,"UPDATE users SET password='$new_password' WHERE username='$username'");
        $success="Password updated successfully! <a href='index.php'>Login here</a>";
    } else { $errors[]="Username not found!"; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password - Salama Coach</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body{background:#f2f2f2;display:flex;justify-content:center;align-items:center;height:100vh;font-family:Arial;}
.container{background:white;padding:30px;border-radius:10px;width:400px;box-shadow:0px 5px 15px rgba(0,0,0,0.3);}
</style>
</head>
<body>
<div class="container">
<h3 class="mb-3 text-center">Reset Password</h3>

<?php if(!empty($errors)):?><div class="alert alert-danger"><?=implode('<br>',$errors)?></div><?php endif; ?>
<?php if($success):?><div class="alert alert-success"><?=$success?></div><?php endif; ?>

<form method="POST">
<input type="text" name="username" class="form-control mb-2" placeholder="Enter Username" required>
<input type="password" name="new_password" class="form-control mb-3" placeholder="New Password" required>
<button type="submit" name="reset" class="btn btn-warning w-100">Reset Password</button>
</form>
<div class="mt-2 text-center"><a href="index.php">Back to Login</a></div>
</div>
</body>
</html>
