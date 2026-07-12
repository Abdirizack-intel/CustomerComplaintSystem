<?php
session_start();
include "includes/db.php";

$message = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = mysqli_prepare($conn,"SELECT id, fullname, password FROM users WHERE email=?");
    mysqli_stmt_bind_param($sql,"s",$email);
    mysqli_stmt_execute($sql);

    $result = mysqli_stmt_get_result($sql);

    if(mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password,$user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];

           header("Location: user/dashboard.php");
            exit();

        }else{
            $message = "Incorrect password!";
        }

    }else{
        $message = "Email not found!";
    }

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Login</h2>

<?php
if($message != ""){
    echo "<p style='color:red;'>$message</p>";
}
?>

<form method="POST">

<input type="email" name="email" placeholder="Email Address" required>

<input type="password" name="password" placeholder="Password" required>

<input type="submit" name="login" value="Login">

</form>

<p>
Don't have an account?
<a href="register.php">Register</a>
</p>

</div>

</body>
</html>