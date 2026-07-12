<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){

    $id = (int)$_GET['id'];

    mysqli_query($conn,"DELETE FROM users WHERE id='$id'");

}

header("Location: users.php");
exit();
?>