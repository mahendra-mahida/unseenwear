<?php
session_start();
include_once("includes/config.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>About Us - Unseenwear</title>

  <?php include_once("includes/style.php"); ?>
</head>

<body>
  <?php include_once("includes/header.php"); ?>

  <section class="bw-page bw-about-page">
    <div class="container">
      <div class="bw-page-header">
        <p class="page-eyebrow">About Us</p>
        <h1 class="bw-page-title">Built to feel calm, sharp, and easy to shop.</h1>
        <p class="bw-page-subtitle">Unseenwear is a clean retail experience for modern essentials, with a focus on comfort, clarity, and dependable service.</p>
      </div>

      <div class="about-hero-grid">
        <article class="bw-panel about-card about-card-hero">
          <p class="section-eyebrow">Who We Are</p>
          <h2>Fashion without noise.</h2>
          <p>Unseenwear is a simple place to shop elevated everyday pieces. The brand focuses on clean visuals, practical comfort, and a smooth buying experience from product discovery to checkout.</p>
          <div class="about-stat-row">
            <div><strong>01</strong><span>Clear product-first layout</span></div>
            <div><strong>02</strong><span>Secure, direct ordering flow</span></div>
            <div><strong>03</strong><span>Made for mobile and desktop</span></div>
          </div>
        </article>

        <aside class="bw-panel about-card about-card-side">
          <p class="section-eyebrow">Our Mission</p>
          <h2>Keep the experience refined.</h2>
          <p>We want the site to feel premium without being heavy. Every page should load cleanly, read quickly, and guide shoppers with less friction.</p>
          <ul class="about-points">
            <li>Thoughtful product presentation</li>
            <li>Reliable checkout and support</li>
            <li>Consistent mobile-friendly spacing</li>
          </ul>
        </aside>
      </div>

      <div class="about-values-grid">
        <article class="bw-panel about-value-card">
          <h3>Quality</h3>
          <p>We present products with stronger hierarchy and cleaner visuals so the catalog feels intentional.</p>
        </article>
        <article class="bw-panel about-value-card">
          <h3>Clarity</h3>
          <p>Navigation, actions, and supporting copy stay simple so shoppers can move without confusion.</p>
        </article>
        <article class="bw-panel about-value-card">
          <h3>Trust</h3>
          <p>Every detail is tuned to make the purchase flow feel dependable and familiar across devices.</p>
        </article>
      </div>
    </div>
  </section>

  <?php include_once("includes/footer.php"); ?>
  <?php include_once("includes/script.php"); ?>
</body>

</html>