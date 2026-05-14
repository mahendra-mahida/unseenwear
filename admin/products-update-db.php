<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    extract($_POST);

    // Escape all user inputs
    $productname = mysqli_real_escape_string($conn, $productname);
    $productdesc = mysqli_real_escape_string($conn, $productdesc);
    $productprice = mysqli_real_escape_string($conn, $productprice);
    $catid = mysqli_real_escape_string($conn, $catid);
    $subcatid = mysqli_real_escape_string($conn, $subcatid);

    // Check if a new image is uploaded
    if ($_FILES['image']['error'] == 0) {
        $filename = time() . "_" . $_FILES['image']['name'];
        $path = "../images/products/" . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
            // Update product with new image
            $qry = "UPDATE products SET
                        productname='$productname',
                        productdesc='$productdesc',
                        productprice='$productprice',
                        catid='$catid',
                        subcatid='$subcatid',
                        image='$filename'
                    WHERE id=$id";
            mysqli_query($conn, $qry) or exit("Product update fail: " . mysqli_error($conn));

            // Delete old image if exists
            if (!empty($oldimage) && file_exists("../images/products/$oldimage")) {
                unlink("../images/products/$oldimage");
            }

            $_SESSION['error'] = "Product Updated successfully";
            header("location:products.php");
        } else {
            $_SESSION['error'] = "File upload failed";
            header("location:products-edit.php?id=$id");
        }
    } else {
        // Update product without changing image
        $qry = "UPDATE products SET
                    productname='$productname',
                    productdesc='$productdesc',
                    productprice='$productprice',
                    catid='$catid',
                    subcatid='$subcatid'
                WHERE id=$id";
        mysqli_query($conn, $qry) or exit("Product update fail: " . mysqli_error($conn));
        $_SESSION['error'] = "Product Updated successfully";
        header("location:products.php");
    }

} else {
    $_SESSION['error'] = "You are not authorized to access this page without login";
    header("location:index.php");
}
?>
