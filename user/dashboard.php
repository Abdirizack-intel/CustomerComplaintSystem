<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['user_id'])){
     header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$pending = mysqli_query($conn,"SELECT * FROM complaints WHERE user_id='$user_id' AND status='Pending'");
$progress = mysqli_query($conn,"SELECT * FROM complaints WHERE user_id='$user_id' AND status='In Progress'");
$resolved = mysqli_query($conn,"SELECT * FROM complaints WHERE user_id='$user_id' AND status='Resolved'");

$total = mysqli_query($conn,"SELECT * FROM complaints WHERE user_id='$user_id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="navbar">

<h2>Complaint System</h2>

<div>
<a href="dashboard.php">Home</a>
<a href="submit_complaint.php">Submit Complaint</a>
<a href="my_complaints.php">My Complaints</a>
<a href="logout.php">Logout</a>
</div>

</div>

<div class="dashboard">

<h1>Welcome, <?php echo $_SESSION['fullname']; ?></h1>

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
