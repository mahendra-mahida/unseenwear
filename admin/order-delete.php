<?php
session_start();
if(isset($_SESSION['uname'])){
    include_once('includes/config.php');

    if(isset($_GET['id']) && is_numeric($_GET['id'])){
        $id = intval($_GET['id']);

        $qry = "DELETE FROM orders WHERE id=$id";
        if(mysqli_query($conn, $qry)){
            $_SESSION['success'] = "Order deleted successfully";
        } else {
            $_SESSION['error'] = "Order delete failed: " . mysqli_error($conn);
        }
    } else {
        $_SESSION['error'] = "Invalid order ID";
    }

    header("location:orders.php");
    exit();

}else{
    $_SESSION['error'] = "You are not authorized to access this page without login";
    header("location:index.php");
    exit();
}
?>
