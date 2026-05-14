<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    extract($_POST);
    $catdesc=mysqli_real_escape_string($conn,$catdesc);

    if ($_FILES['image']['error'] == 0) {
        $filename = time() . "_" . $_FILES['image']['name'];
        $path = "../images/categories/" . $filename;
        $catdesc = mysqli_real_escape_string($conn, $catdesc);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
            $qry = "update categories set catname='" . $catname . "',catdesc='" . $catdesc . "',image='" . $filename . "'where id=$id";
            mysqli_query($conn, $qry) or exit("Categories update fail" . mysqli_error($conn));
            $_SESSION['error'] = "Categorie Update successfully";
            header("location:categorie.php");
        } else {
            $_SESSION['error'] = "file upload fail";
            header("location:categorie-add.php");
        }
    } else {
        $qry = "update categories set catname='" . $catname . "',catdesc='" . $catdesc . "'where id=$id";
        mysqli_query($conn, $qry) or exit("Categories insert fail" . mysqli_error($conn));
        $_SESSION['error'] = "Categorie Updated successfully";
        header("location:categorie.php");
    }
} else {
    $_SESSION['error'] = "You are not authorize to access this page without login";
    header("location:index.php");
}
