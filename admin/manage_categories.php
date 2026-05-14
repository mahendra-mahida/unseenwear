<?php
session_start();
if (isset($_SESSION['uname'])) {
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image" href="dist/img/mainbazaar.png">
    <title>Mainbazaar | Manage Categories</title>

    <!-- style -->
    <?php include_once('includes/style.php'); ?>

    <!-- DataTables -->
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="dist/img/mainbazaar.png" alt="mainbazaar" height="60" width="60">
        </div>

        <!-- Navbar -->
        <?php include_once('includes/header.php'); ?>

        <!-- Sidebar -->
        <?php include_once('includes/sidebar.php'); ?>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Content Header -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Manage Categories</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
                                <li class="breadcrumb-item active">Categories</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.content-header -->

            <!-- Main Content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">

                            <!-- Categories Table -->
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Select Featured Categories</h3>
                                </div>

                                <div class="card-body">
                                    <?php
                                    include_once('includes/config.php');

                                    // Update featured categories
                                    if (isset($_POST['update_featured_cat'])) {
                                        $featured_cat = $_POST['featured_cat'] ?? [];
                                        mysqli_query($conn, "UPDATE categories SET is_featured = 0");
                                        if (!empty($featured_cat)) {
                                            foreach ($featured_cat as $cid) {
                                                $cid = (int)$cid;
                                                mysqli_query($conn, "UPDATE categories SET is_featured = 1 WHERE id=$cid");
                                            }
                                        }
                                        echo '<div class="alert alert-success">✅ Featured categories updated successfully!</div>';
                                    }

                                    // Fetch categories
                                    $catqry = "SELECT * FROM categories ORDER BY id";
                                    $catresult = mysqli_query($conn, $catqry) or die("Category fetch failed: " . mysqli_error($conn));
                                    ?>

                                    <form method="post">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Select</th>
                                                    <th>ID</th>
                                                    <th>Image</th>
                                                    <th>Category Name</th>
                                                    <th>Featured?</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($catrow = mysqli_fetch_assoc($catresult)) { ?>
                                                    <tr>
                                                        <td>
                                                            <input type="checkbox" name="featured_cat[]" value="<?php echo $catrow['id']; ?>" <?php if ($catrow['is_featured'] == 1) echo "checked"; ?>>
                                                        </td>
                                                        <td><?php echo $catrow['id']; ?></td>
                                                        <td>
                                                            <img src="../images/categories/<?php echo $catrow['image']; ?>"
                                                                alt="category" width="100" height="100">
                                                        </td>
                                                        <td><?php echo $catrow['catname']; ?></td>
                                                        <td><?php echo $catrow['is_featured'] ? "✅ Yes" : "❌ No"; ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>

                                        <button type="submit" name="update_featured_cat" class="btn btn-success mt-3">Update Featured Categories</button>
                                    </form>
                                </div>
                            </div>
                            <!-- /.card -->

                        </div>
                    </div>
                </div>
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <?php include_once('includes/footer.php'); ?>
    </div>
    <!-- ./wrapper -->

    <!-- Scripts -->
    <?php include_once('includes/script.php'); ?>
    <script src="plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="plugins/jszip/jszip.min.js"></script>
    <script src="plugins/pdfmake/pdfmake.min.js"></script>
    <script src="plugins/pdfmake/vfs_fonts.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    <script>
        $(function() {
            $("#example1").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        });
    </script>

</body>

</html>

<?php
} else {
    $_SESSION['error'] = "You are not authorized to access this page without login";
    header("location:index.php");
}
?>
