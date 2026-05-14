<?php
session_start();
if(isset($_SESSION['uname'])){
    include_once("includes/config.php");
    extract($_POST);
    $filename=time()."_".$_FILES['image']['name'];
    $path="../images/categories/".$filename;
    $catdesc=mysqli_real_escape_string($conn,$catdesc);

    if(move_uploaded_file($_FILES['image']['tmp_name'],$path)){
      $qry="insert into categories (catname,catdesc,image) values('".$catname."','".$catdesc."','".$filename."')";
      mysqli_query($conn,$qry) or exit("Categories insert fail".mysqli_error($conn));
      $_SESSION['error'] = "Categorie added successfully";
      header("location:categorie-add.php");
    }else{
      $_SESSION['error'] = "file upload fail";
      header("location:categorie-add.php");
    }

}else{
  $_SESSION['error'] = "You are not authorize to access this page without login";
  header("location:index.php");
}
?>