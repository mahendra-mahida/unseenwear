<?php
session_start();
if(isset($_SESSION['uname'])){
    include_once('includes/config.php');
    $id=$_REQUEST["id"];
    $qry="delete from subcategories where id=$id";
    mysqli_query($conn,$qry) or exit("delete fail".mysqli_error($conn));
    $_SESSION['error'] = "Sub Categorie Deleted";
    header("location:subcategorie.php");

}else{
  $_SESSION['error'] = "You are not authorize to access this page without login";
  header("location:index.php");
}
?>