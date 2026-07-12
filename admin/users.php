<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$users = mysqli_query($conn,"SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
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

<h2>Registered Users</h2>

<table>

<tr>
<th>ID</th>
<th>Full Name</th>
<th>Email</th>
<th>Joined</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($users)){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['fullname']); ?></td>

<td><?= htmlspecialchars($row['email']); ?></td>

<td><?= $row['created_at']; ?></td>

<td>

<a href="view_user.php?id=<?= $row['id']; ?>">View</a> |

<a href="delete_user.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this user?')">Delete</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>