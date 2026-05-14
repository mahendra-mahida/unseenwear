<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
$avatarLetter = strtoupper(substr($username, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Unseenwear - Profile</title>
    <link rel="shortcut icon" href="includes/images/lg.png" type="image/x-icon">
    <?php include_once('includes/style.php'); ?>
</head>

<body>
    <?php include_once('includes/header.php'); ?>

    <section class="bw-page bw-profile-page">
        <div class="container">
            <div class="bw-page-header">
                <h1 class="bw-page-title">Profile</h1>
                <p class="bw-page-subtitle">Manage your account and shopping preferences.</p>
            </div>

            <div class="profile-hero">
                <div class="profile-cover"></div>
                <div class="profile-avatar"><?php echo htmlspecialchars($avatarLetter); ?></div>
                <div class="profile-meta">
                    <h2><?php echo htmlspecialchars($username); ?></h2>
                    <p>Welcome back to your premium shopping space.</p>
                </div>
            </div>

            <div class="settings-list">
                <a class="settings-item" href="cartview.php">
                    <span class="left"><i class="fa-solid fa-bag-shopping"></i> My Cart</span>
                    <i class="fa-solid fa-angle-right"></i>
                </a>
                <a class="settings-item" href="checkout.php">
                    <span class="left"><i class="fa-solid fa-credit-card"></i> Checkout</span>
                    <i class="fa-solid fa-angle-right"></i>
                </a>
                <a class="settings-item" href="contact.php">
                    <span class="left"><i class="fa-regular fa-bell"></i> Notifications</span>
                    <i class="fa-solid fa-angle-right"></i>
                </a>
                <a class="settings-item" href="terms.php">
                    <span class="left"><i class="fa-solid fa-shield"></i> Privacy & Terms</span>
                    <i class="fa-solid fa-angle-right"></i>
                </a>
                <a class="settings-item" href="logout.php">
                    <span class="left"><i class="fa-solid fa-right-from-bracket"></i> Logout</span>
                    <i class="fa-solid fa-angle-right"></i>
                </a>
            </div>
        </div>
    </section>

    <?php include_once('includes/footer.php'); ?>
    <?php include_once('includes/script.php'); ?>
</body>

</html>
