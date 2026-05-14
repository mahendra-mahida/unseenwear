<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    extract($_POST);
    $subcatdesc=mysqli_real_escape_string($conn,$subcatdesc);

    if ($_FILES['image']['error'] == 0) {
        $filename = time() . "_" . $_FILES['image']['name'];
        $path = "../images/subcategories/" . $filename;
        $catdesc = mysqli_real_escape_string($conn, $catdesc);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
            $qry = "update subcategories set catid='".$catid."',subcatname='" . $subcatname . "',subcatdesc='" . $subcatdesc . "',image='" . $filename . "'where id=$id";
            mysqli_query($conn, $qry) or exit("Sub Categories update fail" . mysqli_error($conn));
            $_SESSION['error'] = "Sub Categorie Update successfully";
            header("location:subcategorie.php");
        } else {
            $_SESSION['error'] = "file upload fail";
            header("location:subcategorie-add.php");
        }
    } else {
        $qry = "update subcategories set catid='".$catid."',subcatname='" . $subcatname . "',subcatdesc='" . $subcatdesc . "'where id=$id";
        mysqli_query($conn, $qry) or exit("Categories insert fail" . mysqli_error($conn));
        $_SESSION['error'] = "Sub Categorie Updated successfully";
        header("location:subcategorie.php");
    }
} else {
    $_SESSION['error'] = "You are not authorize to access this page without login";
    header("location:index.php");
}
