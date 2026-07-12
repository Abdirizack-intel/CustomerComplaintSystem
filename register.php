<?php
session_start();
include "includes/db.php";

$message = "";

if(isset($_POST['register'])){

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password != $confirm){
        $message = "Passwords do not match!";
    }else{

        $check = mysqli_prepare($conn,"SELECT id FROM users WHERE email=?");
        mysqli_stmt_bind_param($check,"s",$email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if(mysqli_stmt_num_rows($check) > 0){
            $message = "Email already exists!";
        }else{

            $hashed = password_hash($password,PASSWORD_DEFAULT);

            $insert = mysqli_prepare($conn,"INSERT INTO users(fullname,email,password) VALUES(?,?,?)");
            mysqli_stmt_bind_param($insert,"sss",$fullname,$email,$hashed);

           if(mysqli_stmt_execute($insert)){
    $message = "Registration Successful!";
}else{
    $message = "Registration Failed: " . mysqli_error($conn);
}
        }

    }

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h2>Create Account</h2>

<?php
if($message!=""){
echo "<p>$message</p>";
}
?>

<form method="POST">

<input type="text" name="fullname" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="password" name="password" placeholder="Password" required>

<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<input type="submit" name="register" value="Register">

</form>

<p>Already have an account?
<a href="login.php">Login</a>
</p>

</div>

</body>
</html>