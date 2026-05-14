<?php
session_start();
if(isset($_SESSION['uname'])){
    include_once("includes/config.php");
    extract($_POST);
    $filename=time()."_".$_FILES['image']['name'];
    $path="../images/subcategories/".$filename;
    $subcatdesc=mysqli_real_escape_string($conn,$subcatdesc);

    if(move_uploaded_file($_FILES['image']['tmp_name'],$path)){
      $qry="insert into subcategories (catid,subcatname,subcatdesc,image) values('".$catid."','".$subcatname."','".$subcatdesc."','".$filename."')";
      mysqli_query($conn,$qry) or exit("Sub Categories insert fail".mysqli_error($conn));
      $_SESSION['error'] = "Sub Categorie added successfully";
      header("location:subcategorie-add.php");
    }else{
      $_SESSION['error'] = "file upload fail";
      header("location:subcategorie-add.php");
    }

}else{
  $_SESSION['error'] = "You are not authorize to access this page without login";
  header("location:index.php");
}
?>