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
    $usernameRaw = isset($_POST['username']) ? trim($_POST['username']) : '';
    $emailRaw = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phoneRaw = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $username = mysqli_real_escape_string($conn, $usernameRaw);
    $email = mysqli_real_escape_string($conn, $emailRaw);
    $phoneNormalized = preg_replace('/\D+/', '', $phoneRaw);
    $phone = mysqli_real_escape_string($conn, $phoneNormalized);

    if ($usernameRaw === '' || $password === '') {
        $error = "Username and password are required.";
    } elseif ($emailRaw === '' && $phoneNormalized === '') {
        $error = "Please enter email or mobile number.";
    } elseif ($emailRaw !== '' && !filter_var($emailRaw, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($phoneNormalized !== '' && strlen($phoneNormalized) < 10) {
        $error = "Please enter a valid mobile number.";
    } else {
        $emailForStore = $emailRaw !== '' ? $email : ($phone . '@phone.local');

        $conditions = ["username='$username'", "email='$emailForStore'"];
        if ($phoneNormalized !== '') {
            $conditions[] = "phone='$phone'";
        }

        $checkQry = "SELECT id FROM users WHERE " . implode(' OR ', $conditions) . " LIMIT 1";
        $check = mysqli_query($conn, $checkQry);

        if ($check && mysqli_num_rows($check) > 0) {
            $error = "Username, email or mobile already exists!";
        } else {
            $safePassword = mysqli_real_escape_string($conn, $password);
            $insertColumns = "username,email,password";
            $insertValues = "'$username','$emailForStore','$safePassword'";
            if ($phoneNormalized !== '') {
                $insertColumns .= ",phone";
                $insertValues .= ",'$phone'";
            }

            $qry = "INSERT INTO users ($insertColumns) VALUES ($insertValues)";
            if (mysqli_query($conn, $qry)) {
                $new_user_id = mysqli_insert_id($conn);
                $_SESSION['user_id'] = $new_user_id;
                $_SESSION['username'] = $usernameRaw;
                header("Location: index.php");
                exit();
            } else {
                $error = "Registration failed. Try again!";
            }
        }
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
    <title>Unseenwear - Register</title>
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

    <!-- Start Main Top -->
    <?php
    include_once('includes/header.php');
    ?>
    <div class="bw-page">
        <div class="container bw-auth-wrap">
            <div class="bw-panel bw-auth-card">
                <h3 class="text-center mb-2">Create Account</h3>
                <p class="text-center bw-auth-subtitle">Sign up with email, mobile number, or Google</p>
                <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                <?php
                if (isset($_SESSION['auth_notice'])) {
                    echo "<div class='alert alert-warning'>" . htmlspecialchars($_SESSION['auth_notice'], ENT_QUOTES, 'UTF-8') . "</div>";
                    unset($_SESSION['auth_notice']);
                }
                ?>

                <a href="google-login.php?target=register" class="bw-btn bw-btn-secondary w-100 auth-google-btn">
                    <i class="fa-brands fa-google"></i> Continue with Google
                </a>

                <div class="auth-divider"><span>or</span></div>
                <form method="post" class="bw-form-stack">
                    <div>
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                    </div>
                    <div>
                        <input type="email" name="email" class="form-control" placeholder="Email (optional)">
                    </div>
                    <div>
                        <input type="tel" name="phone" class="form-control" placeholder="Mobile Number (optional)" pattern="[0-9]{10,15}">
                    </div>
                    <div>
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <button type="submit" class="bw-btn bw-btn-primary w-100">Register</button>
                </form>
                <p class="text-center mt-3">Already have an account? <a href="login.php">Login</a></p>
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