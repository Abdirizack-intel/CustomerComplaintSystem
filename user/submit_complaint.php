<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['user_id'])){
   header("Location: ../login.php");
exit();
}

$message="";

if(isset($_POST['submit'])){

$user=$_SESSION['user_id'];
$category=$_POST['category'];
$title=$_POST['title'];
$description=$_POST['description'];

$image="";

if(isset($_FILES['image']) && $_FILES['image']['name']!=""){

$image=time()."_".$_FILES['image']['name'];

move_uploaded_file($_FILES['image']['tmp_name'],"uploads/".$image);

}

$sql=mysqli_prepare($conn,"INSERT INTO complaints(user_id,category,title,description,image) VALUES(?,?,?,?,?)");

mysqli_stmt_bind_param($sql,"issss",$user,$category,$title,$description,$image);

if(mysqli_stmt_execute($sql)){
$message="Complaint submitted successfully!";
}else{
$message="Error submitting complaint.";
}

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Submit Complaint</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

<h2>Submit Complaint</h2>

<?php
if($message!=""){
echo "<p style='color:green;'>$message</p>";
}
?>

<form method="POST" enctype="multipart/form-data">

<select name="category" required>

<option value="">Select Category</option>

<option>Product</option>

<option>Service</option>

<option>Billing</option>

<option>Staff</option>

<option>Delivery</option>

<option>Other</option>

</select>

<input type="text" name="title" placeholder="Complaint Title" required>

<textarea name="description" rows="6" placeholder="Describe your complaint..." required></textarea>

<input type="file" name="image">

<input type="submit" name="submit" value="Submit Complaint">

</form>

<br>

<a href="dashboard.php">← Back to Dashboard</a>

</div>

</body>

</html>