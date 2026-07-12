<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['user_id'])){
      header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = mysqli_query($conn,"
SELECT complaints.*, replies.reply
FROM complaints
LEFT JOIN replies
ON complaints.id = replies.complaint_id
WHERE complaints.user_id='$user_id'
ORDER BY complaints.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>My Complaints</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="navbar">

<h2>Complaint System</h2>

<div>
<a href="dashboard.php">Dashboard</a>
<a href="submit_complaint.php">Submit Complaint</a>
<a href="logout.php">Logout</a>
<a href="my_complaints.php">My Complaints</a>
</div>

</div>

<div class="dashboard">

<h2>My Complaints</h2>

<table>

<tr>
<th>ID</th>
<th>Category</th>
<th>Title</th>
<th>Status</th>
<th>Date</th>
<th>Admin Reply</th>
</tr>

<?php while($row=mysqli_fetch_assoc($sql)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['title']; ?></td>

<td>

<?php

if($row['status']=="Pending")
echo "<span class='pending'>Pending</span>";

elseif($row['status']=="In Progress")
echo "<span class='progress'>In Progress</span>";

else
echo "<span class='resolved'>Resolved</span>";

?>

</td>

<td><?php echo $row['created_at']; ?></td>

<td>
<?php
if(empty($row['reply'])){
    echo "No reply yet";
}else{
    echo htmlspecialchars($row['reply']);
}
?>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>