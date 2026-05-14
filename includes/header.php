<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);

if (!function_exists('bw_nav_active')) {
  function bw_nav_active($currentPage, $pages)
  {
    return in_array($currentPage, $pages, true) ? 'active' : '';
  }
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Skeleton Loading Container -->
<div id="page-loader" class="page-loader" aria-hidden="true">
  <div class="page-loader-shell" role="status" aria-label="Loading content">
    <span class="page-loader-core"></span>
    <span class="page-loader-orbit orbit-a"></span>
    <span class="page-loader-orbit orbit-b"></span>
    <span class="page-loader-orbit orbit-c"></span>
  </div>
</div>

<div id="backdrop" class="backdrop" onclick="closeSidebar()"></div>

<header class="header bw-header">
  <button id="menu-toggle" class="icon-button" type="button" onclick="openSidebar()" aria-label="Open menu" aria-expanded="false" aria-controls="sidebar">
    <i class="bi bi-list"></i>
  </button>

  <a href="index.php" class="logo-area" aria-label="Unseenwear home">
    <img src="includes/images/lg.png" alt="Unseenwear logo">
    <span>Unseenwear</span>
  </a>

  <div class="header-search-nav" aria-label="Search products">
    <button id="header-search-trigger" type="button" class="header-search-trigger" aria-label="Open search" aria-expanded="false">
      <i class="bi bi-search"></i>
    </button>

    <div class="header-search-field">
      <input id="header-search-input" type="search" placeholder="Search" autocomplete="off" disabled>
      <button id="header-search-clear" type="button" class="header-search-clear" aria-label="Clear search">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <button id="header-search-cancel" type="button" class="header-search-cancel" aria-label="Cancel search"><i class="bi bi-x-lg"></i></button>
  </div>
</header>

<div id="header-search-dropdown" class="header-search-dropdown" aria-hidden="true">
  <div class="header-search-dropdown-shell">
    <div id="header-search-loading" class="header-search-loading">Searching...</div>
    <div id="header-search-results" class="header-search-results"></div>
  </div>
</div>

<aside class="sidebar" id="sidebar" aria-hidden="true">
  <div class="user-area">
    <a href="index.php" class="logo-area">
      <img src="includes/images/lg.png" alt="Unseenwear logo">
      <span>Unseenwear</span>
    </a>

    <?php if (isset($_SESSION['user_id'])): ?>
      <?php $profileName = isset($_SESSION['username']) ? $_SESSION['username'] : 'User'; ?>
      <div class="sidebar-profile">
        <div class="sidebar-profile-avatar"><?php echo strtoupper(substr($profileName, 0, 1)); ?></div>
        <div class="sidebar-profile-meta">
          <p class="sidebar-profile-label">Signed in</p>
          <p class="sidebar-profile-name"><?php echo htmlspecialchars($profileName, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <nav class="menu" aria-label="Main menu">
    <p class="menu-label">Browse</p>
    <ul>
      <li><a class="<?php echo bw_nav_active($currentPage, ['index.php']); ?>" href="index.php"><i class="bi bi-house-door"></i><span>Home</span></a></li>
      <li><a class="<?php echo bw_nav_active($currentPage, ['wishlist.php']); ?>" href="wishlist.php"><i class="bi bi-heart"></i><span>Wishlist</span></a></li>
      <?php if (isset($_SESSION['user_id'])): ?>
        <li><a class="<?php echo bw_nav_active($currentPage, ['profile.php']); ?>" href="profile.php"><i class="bi bi-person"></i><span>Profile</span></a></li>
      <?php endif; ?>
      <li><a class="<?php echo bw_nav_active($currentPage, ['about.php']); ?>" href="about.php"><i class="bi bi-info-circle"></i><span>About</span></a></li>
      <li><a class="<?php echo bw_nav_active($currentPage, ['contact.php']); ?>" href="contact.php"><i class="bi bi-envelope"></i><span>Contact</span></a></li>
      <?php if (!isset($_SESSION['user_id'])): ?>
        <li><a class="<?php echo bw_nav_active($currentPage, ['login.php', 'register.php']); ?>" href="login.php"><i class="bi bi-box-arrow-in-right"></i><span>Login</span></a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <div class="sidebar-bottom">
    <p class="menu-label">Account</p>
    <div class="theme-toggle-switch" role="group" aria-label="Theme switch">
      <button class="theme-segment" type="button" id="theme-option-light" aria-pressed="true">
        <i class="bi bi-sun"></i>
        <span>Light</span>
      </button>
      <button class="theme-segment" type="button" id="theme-option-dark" aria-pressed="false">
        <i class="bi bi-moon"></i>
        <span>Dark</span>
      </button>
    </div>

  <?php if (isset($_SESSION['user_id'])): ?>
    <a class="logout-area" href="logout.php">
      <i class="bi bi-box-arrow-right"></i>
      <span>Logout</span>
    </a>
  <?php endif; ?>
  </div>
</aside>