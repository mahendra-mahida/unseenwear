<footer class="footer">
  <?php
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
  ?>

  <?php
  $currentPage = basename($_SERVER['PHP_SELF']);
  $accountHref = isset($_SESSION['user_id']) ? 'profile.php' : 'login.php';
  ?>

  <div class="footer-container">
    <div class="footer-column brand footer-brand">
      <a href="index.php" class="footer-brand-name">Unseenwear</a>
      <p class="footer-tagline">Street-ready essentials built for comfort and everyday movement.</p>

      <div class="footer-contact-list">
        <a href="tel:+916359731576"><i class="bi bi-telephone"></i><span>+91 6359731576</span></a>
        <a href="mailto:mahidam44@gmail.com"><i class="bi bi-envelope"></i><span>mahidam44@gmail.com</span></a>
      </div>

      <div class="social-icons" aria-label="Social media links">
        <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
        <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
      </div>
    </div>

    <div class="footer-column links">
      <h4>Quick Links</h4>
      <ul class="footer-links-grid">
        <li><a href="viewproduct.php">All Products</a></li>
        <li><a href="viewsubcatgories.php">Sub Categories</a></li>
        <li><a href="wishlist.php">Wishlist</a></li>
        <li><a href="cartview.php">Cart</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="terms.php">Terms and Conditions</a></li>
      </ul>
    </div>

    <div class="footer-column newsletter">
      <h4>Newsletter</h4>
      <p>New drops and exclusive offers, straight to your inbox.</p>
      <form class="subscribe-form" action="javascript:void(0);">
        <input type="email" placeholder="Your email" required>
        <button type="submit">Subscribe</button>
      </form>
      <small class="footer-note">No spam.</small>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© 2026 Unseenwear. All rights reserved.</p>
    <div class="footer-mini-links">
      <a href="terms.php">Terms</a>
      <a href="contact.php">Support</a>
    </div>
  </div>

  <nav class="mobile-bottom-nav" aria-label="Mobile navigation">
    <a href="index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>" aria-label="Home">
      <i class="bi bi-house-door"></i>
      <span>Home</span>
    </a>
    <a href="wishlist.php" class="<?php echo $currentPage === 'wishlist.php' ? 'active' : ''; ?>" aria-label="Wishlist">
      <i class="bi bi-heart"></i>
      <span>Wishlist</span>
    </a>
    <a href="cartview.php" class="<?php echo in_array($currentPage, array('cartview.php', 'checkout.php')) ? 'active' : ''; ?>" aria-label="Bag">
      <i class="bi bi-bag"></i>
      <span>Bag</span>
    </a>
    <a href="<?php echo $accountHref; ?>" class="<?php echo in_array($currentPage, array('login.php', 'register.php', 'profile.php')) ? 'active' : ''; ?>" aria-label="Profile">
      <i class="bi bi-person"></i>
      <span>Profile</span>
    </a>
  </nav>
</footer>