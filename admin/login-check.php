<?php
session_start();
include_once('includes/config.php');
extract($_POST);

// Escape inputs to avoid SQL injection
$username = mysqli_real_escape_string($conn, $username);
$password = mysqli_real_escape_string($conn, $password);

// Correct SQL query
$qry = "SELECT * FROM `admin_users` WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $qry) or exit("Select user fail: " . mysqli_error($conn));

$count = mysqli_num_rows($result);

if ($count > 0) {
    $_SESSION['uname'] = $username;
    header("location:homepage.php");
} else {
    $_SESSION["error"] = "username or password is incorrect";
    header("location:index.php");
}
?>
