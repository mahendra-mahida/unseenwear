<?php
session_start();
if(isset($_SESSION['uname'])){
    include_once("includes/config.php");

    // Escape all inputs
    $catid        = mysqli_real_escape_string($conn, $_POST['catid']);
    $subcatid     = mysqli_real_escape_string($conn, $_POST['subcatid']);
    $productname  = mysqli_real_escape_string($conn, $_POST['productname']);
    $productdesc  = mysqli_real_escape_string($conn, $_POST['productdesc']);
    $productprice = mysqli_real_escape_string($conn, $_POST['productprice']);

    // Handle image
    $filename = time()."_".$_FILES['image']['name'];
    $path = "../images/products/".$filename;

    if(move_uploaded_file($_FILES['image']['tmp_name'],$path)){
        $qry = "INSERT INTO products (catid, subcatid, productname, productdesc, productprice, image)
                VALUES ('$catid','$subcatid','$productname','$productdesc','$productprice','$filename')";

        if(mysqli_query($conn,$qry)){
            $_SESSION['error'] = "Products added successfully";
        } else {
            $_SESSION['error'] = "Products insert fail: " . mysqli_error($conn);
        }
        header("location:products-add.php");
    }else{
        $_SESSION['error'] = "File upload fail";
        header("location:products-add.php");
    }

}else{
    $_SESSION['error'] = "You are not authorized to access this page without login";
    header("location:index.php");
}
?>
    