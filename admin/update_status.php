<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: complaints.php");
    exit();
}

$id = $_GET['id'];

if(isset($_POST['update'])){

    $status = $_POST['status'];

    $sql = mysqli_prepare($conn,"UPDATE complaints SET status=? WHERE id=?");
    mysqli_stmt_bind_param($sql,"si",$status,$id);

    if(mysqli_stmt_execute($sql)){
        header("Location: complaints.php");
        exit();
    }
}

$result = mysqli_query($conn,"SELECT * FROM complaints WHERE id='$id'");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Complaint Status</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

<h2>Update Complaint Status</h2>

<form method="POST">

<label>Status</label>

<select name="status" required>

<option value="Pending" <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>

<option value="In Progress" <?php if($row['status']=="In Progress") echo "selected"; ?>>In Progress</option>

<option value="Resolved" <?php if($row['status']=="Resolved") echo "selected"; ?>>Resolved</option>

</select>

<input type="submit" name="update" value="Update Status">

</form>

<br>

<a href="complaints.php">← Back to Complaints</a>

</div>

</body>
</html>