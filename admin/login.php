<?php
session_start();
include "../includes/db.php";

$message="";

if(isset($_POST['login'])){

$username=$_POST['username'];
$password=$_POST['password'];

$sql = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username'");

if(mysqli_num_rows($sql) == 1){

    $admin = mysqli_fetch_assoc($sql);

if($password==$admin['password']){

$_SESSION['admin']=$admin['username'];

header("Location: dashboard.php");
exit();

}else{
$message="Wrong Password";
}

}else{
$message="Admin Not Found";
}

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Login</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

<h2>Admin Login</h2>

<?php
if($message!=""){
echo "<p style='color:red;'>$message</p>";
}
?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<input type="submit" name="login" value="Login">

</form>

</div>

</body>

</html>