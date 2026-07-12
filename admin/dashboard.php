<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

$total=mysqli_query($conn,"SELECT * FROM complaints");
$pending=mysqli_query($conn,"SELECT * FROM complaints WHERE status='Pending'");
$progress=mysqli_query($conn,"SELECT * FROM complaints WHERE status='In Progress'");
$resolved=mysqli_query($conn,"SELECT * FROM complaints WHERE status='Resolved'");
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="navbar">

<h2>Admin Panel</h2>

<div>

<a href="dashboard.php">Dashboard</a>

<a href="complaints.php">Complaints</a>
<a href="users.php">Users</a>

<a href="logout.php">Logout</a>

</div>

</div>

<div class="dashboard">

<h1>Welcome Admin</h1>

<div class="cards">

<div class="card">
<h2><?php echo mysqli_num_rows($total); ?></h2>
<p>Total Complaints</p>
</div>

<div class="card">
<h2><?php echo mysqli_num_rows($pending); ?></h2>
<p>Pending</p>
</div>

<div class="card">
<h2><?php echo mysqli_num_rows($progress); ?></h2>
<p>In Progress</p>
</div>

<div class="card">
<h2><?php echo mysqli_num_rows($resolved); ?></h2>
<p>Resolved</p>
</div>

</div>

</div>

</body>

</html>