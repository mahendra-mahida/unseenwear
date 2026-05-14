<?php
session_start();
if(isset($_SESSION['uname'])){
    include_once('includes/config.php');

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // secure password

    $qry = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    if(mysqli_query($conn, $qry)){
        $_SESSION['success'] = "User added successfully";
        header("location:users.php");
    } else {
        $_SESSION['error'] = "User add failed: " . mysqli_error($conn);
        header("location:users-add.php");
    }

}else{
    $_SESSION['error'] = "You are not authorized to access this page without login";
    header("location:index.php");
}
?>
