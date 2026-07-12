<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$sql = mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>User Details</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">

<h2>User Details</h2>

<p><strong>ID:</strong> <?= $user['id']; ?></p>

<p><strong>Name:</strong> <?= htmlspecialchars($user['fullname']); ?></p>

<p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>

<p><strong>Joined:</strong> <?= $user['created_at']; ?></p>

<br>

<a href="users.php">← Back</a>

</div>

</body>
</html>