<?php
session_start();
include("includes/config.php");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $qry = "INSERT INTO contact_message (name, subject, email, message, created_at)
            VALUES ('$name', '$subject', '$email', '$message', NOW())";

    if (mysqli_query($conn, $qry)) {
        $success = "✅ Your message has been sent successfully!";
    } else {
        $error = "❌ Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Contact Us - Unseenwear</title>
    <?php include_once("includes/style.php"); ?>
</head>

<body>
    <?php include_once("includes/header.php"); ?>

    <section class="bw-page bw-contact-page">
    <div class="container">
        <div class="bw-page-header">
            <p class="page-eyebrow">Contact Us</p>
            <h1 class="bw-page-title">Reach the right team, fast.</h1>
            <p class="bw-page-subtitle">Questions about orders, product details, or support? Send a message and we’ll reply as quickly as possible.</p>
        </div>
        <div class="row g-3 contact-layout">
            <div class="col-md-6">
                <div class="bw-panel p-4 contact-form-card">
                    <p class="section-eyebrow">Message</p>
                    <h3 class="contact-section-title">Get in touch</h3>
                    <p class="contact-intro">Use the form below for support, order questions, or feedback. We keep the process short and direct.</p>
                    <?php if (!empty($success)) { ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php } elseif (!empty($error)) { ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php } ?>

                    <form method="post" action="" class="bw-form-stack">
                        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                        <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                        <textarea name="message" class="form-control" rows="5" placeholder="Your Message" required></textarea>
                        <button type="submit" class="bw-btn bw-btn-primary w-100">Send Message</button>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="bw-panel p-4 contact-info-card">
                    <p class="section-eyebrow">Support</p>
                    <h3 class="contact-section-title">Contact information</h3>
                    <div class="contact-info">
                        <div class="contact-info-item">
                            <span>Address</span>
                            <strong>T.N. Rao College, Rajkot, Gujarat, India</strong>
                        </div>
                        <div class="contact-info-item">
                            <span>Phone</span>
                            <strong>+91 98765 43210</strong>
                        </div>
                        <div class="contact-info-item">
                            <span>Email</span>
                            <strong>support@unseenwear.com</strong>
                        </div>
                    </div>
                    <div class="contact-support-grid">
                        <div class="contact-support-pill">
                            <span>Response time</span>
                            <strong>Within 24 hours</strong>
                        </div>
                        <div class="contact-support-pill">
                            <span>Help topics</span>
                            <strong>Orders, returns, products</strong>
                        </div>
                        <div class="contact-support-pill">
                            <span>Availability</span>
                            <strong>Mon - Sat</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>

    <?php include_once("includes/footer.php"); ?>
    <?php include_once("includes/script.php"); ?>
</body>

</html>