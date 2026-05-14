    <?php
session_start();
include("includes/config.php");

header('Content-Type: text/plain'); // force plain text for AJAX

// Debug sessions
if (!isset($_SESSION['user_id'])) {
    echo "login_required";
    exit();
}

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");

    if ($check && mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$product_id'");
    } else {
        mysqli_query($conn, "INSERT INTO cart (user_id, product_id) VALUES ('$user_id','$product_id')");
    }

    echo "success";
    exit();
}

// Fallback
echo "error: no id received";
exit();
