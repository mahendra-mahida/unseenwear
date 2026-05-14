<?php
session_start();
if(isset($_SESSION['uname'])){
    include_once('includes/config.php');

    $id = intval($_GET['id']);
    $qry = "DELETE FROM users WHERE id=$id";
    if(mysqli_query($conn, $qry)){
        $_SESSION['success'] = "User deleted successfully";
    } else {
        $_SESSION['error'] = "User delete failed: " . mysqli_error($conn);
    }
    header("location:users.php");

}else{
    $_SESSION['error'] = "You are not authorized to access this page without login";
    header("location:index.php");
}
?>
