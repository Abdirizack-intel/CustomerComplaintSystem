<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn,"
SELECT complaints.*, users.fullname, replies.reply
FROM complaints
JOIN users ON complaints.user_id = users.id
LEFT JOIN replies
ON complaints.id = replies.complaint_id
ORDER BY complaints.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Complaints</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <h2>Admin Panel</h2>

    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="complaints.php">Complaints</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="dashboard">

<h2>All Customer Complaints</h2>

<table>

<tr>
<th>ID</th>
<th>Customer</th>
<th>Category</th>
<th>Title</th>
<th>Status</th>
<th>Date</th>
<th>Admin Reply</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['fullname']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['status']; ?></td>

<td><?php echo $row['created_at']; ?></td>

<td>
<?php
if($row['reply']==""){
    echo "No reply yet";
}else{
    echo htmlspecialchars($row['reply']);
}
?>
</td>

<td>
<a href="update_status.php?id=<?php echo $row['id']; ?>">Update</a> |
<a href="reply.php?id=<?php echo $row['id']; ?>">Reply</a> |
<a href="delete_complaint.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this complaint?')">Delete</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>