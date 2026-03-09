<?php
session_start();
include 'db.php';
$errors=[]; $success='';

if(isset($_POST['signup'])){
    $username=$_POST['username'];
    $password=$_POST['password'];
    $role=$_POST['role'];
    $res=mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($res)>0){ $errors[]="Username already exists!"; }
    else{
        mysqli_query($conn,"INSERT INTO users(username,password,role) VALUES('$username','$password','$role')");
        $success="Account created successfully! <a href='index.php'>Login here</a>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sign Up - Salama Coach</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body{background:#f2f2f2;display:flex;justify-content:center;align-items:center;height:100vh;font-family:Arial;}
.container{background:white;padding:30px;border-radius:10px;width:400px;box-shadow:0px 5px 15px rgba(0,0,0,0.3);}
</style>
</head>
<body>
<div class="container">
<h3 class="mb-3 text-center">Sign Up</h3>

<?php if(!empty($errors)):?><div class="alert alert-danger"><?=implode('<br>',$errors)?></div><?php endif; ?>
<?php if($success):?><div class="alert alert-success"><?=$success?></div><?php endif; ?>

<form method="POST">
<input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<select name="role" class="form-select mb-3" required>
<option value="">-- Select Role --</option>
<option value="user">User</option>
<option value="agent">Agent</option>
<option value="admin">Admin</option>
</select>
<button type="submit" name="signup" class="btn btn-primary w-100">Sign Up</button>
</form>
<div class="mt-2 text-center"><a href="index.php">Back to Login</a></div>
</div>
</body>
</html>
