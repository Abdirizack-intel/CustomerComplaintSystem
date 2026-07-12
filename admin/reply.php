<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

if(isset($_POST['send'])){

    $reply = $_POST['reply'];

    $admin = mysqli_query($conn,"SELECT id FROM admins WHERE username='".$_SESSION['admin']."'");
    $adminData = mysqli_fetch_assoc($admin);
    $admin_id = $adminData['id'];

    mysqli_query($conn,"INSERT INTO replies(complaint_id,admin_id,reply)
    VALUES('$id','$admin_id','$reply')");

    header("Location: complaints.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reply</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">

<h2>Reply to Complaint</h2>

<form method="POST">

<textarea name="reply" rows="6" required></textarea>

<input type="submit" name="send" value="Send Reply">

</form>

</div>

</body>
</html>