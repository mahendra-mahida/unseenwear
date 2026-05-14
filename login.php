<?php
session_start();
include("includes/config.php");

if (!function_exists('bw_ensure_users_phone_column')) {
    function bw_ensure_users_phone_column($conn)
    {
        $checkCol = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'phone'");
        if ($checkCol && mysqli_num_rows($checkCol) === 0) {
            mysqli_query($conn, "ALTER TABLE users ADD COLUMN phone VARCHAR(20) NULL AFTER email");
        }
    }
}

bw_ensure_users_phone_column($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identifierRaw = isset($_POST['identifier']) ? trim($_POST['identifier']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $identifier = mysqli_real_escape_string($conn, $identifierRaw);
    $identifierPhone = mysqli_real_escape_string($conn, preg_replace('/\D+/', '', $identifierRaw));

    $where = ["username='$identifier'", "email='$identifier'"];
    if ($identifierPhone !== '') {
        $where[] = "phone='$identifierPhone'";
    }
    $qry = "SELECT * FROM users WHERE " . implode(' OR ', $where) . " LIMIT 1";
    $result = mysqli_query($conn, $qry);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if ($password === $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("Location: index.php");
            exit();
        } elseif ($row['password'] === 'google_oauth_user') {
            $error = "This account uses Google. Please continue with Google.";
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Account not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<!-- Basic -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <!-- Site Metas -->
    <title>Unseenwear - Login</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Site Icons -->
    <link rel="shortcut icon" href="includes/images/lg.png" type="image/x-icon">
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">
    <?php
    include_once('includes/style.php');
    ?>
</head>

<body>
    <?php
    include_once('includes/header.php');
    ?>

    <div class="bw-page">
        <div class="container bw-auth-wrap">
            <div class="bw-panel bw-auth-card">
                <h3 class="text-center mb-2">Welcome Back</h3>
                <p class="text-center bw-auth-subtitle">Login with username, email, mobile number, or Google</p>
                <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

                <?php
                if (isset($_SESSION['auth_notice'])) {
                    echo "<div class='alert alert-warning'>" . htmlspecialchars($_SESSION['auth_notice'], ENT_QUOTES, 'UTF-8') . "</div>";
                    unset($_SESSION['auth_notice']);
                }
                ?>

                <a href="google-login.php?target=login" class="bw-btn bw-btn-secondary w-100 auth-google-btn">
                    <i class="fa-brands fa-google"></i> Continue with Google
                </a>

                <div class="auth-divider"><span>or</span></div>
                <form method="post" class="bw-form-stack">
                    <div>
                        <input type="text" name="identifier" class="form-control" placeholder="Username / Email / Mobile" required>
                    </div>
                    <div>
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <button type="submit" class="bw-btn bw-btn-primary w-100">Login</button>
                </form>
                <p class="text-center mt-3">Don't have an account? <a href="register.php">Register</a></p>
            </div>
        </div>
    </div>

    <!-- Start Footer  -->
    <?php
    include_once('includes/footer.php');
    ?>
    <!-- End copyright  -->

    <!-- ALL JS FILES -->
    <?php
    include_once('includes/script.php');
    ?>
    <script src="js/slider.js"></script>
</body>
</html>