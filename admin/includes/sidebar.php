<!-- sidebar.php -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<aside class="modern-sidebar" id="sidebar">
  <!-- Brand -->
  <div class="sidebar-brand">
    <a href="../index.php">
      <img src="dist/img/mainbazaar.png" alt="Logo">
      <span class="brand-text">Brother's Wear</span>
    </a>
  </div>

  <!-- Menu -->
  <nav class="sidebar-menu">
    <ul>
      <!-- Dashboard -->
      <li>
        <a href="homepage.php" class="<?= basename($_SERVER['PHP_SELF']) == 'homepage.php' ? 'active' : '' ?>">
          <i class="fa-solid fa-house"></i> <span>Dashboard</span>
        </a>
      </li>

      <!-- Edit Section -->
      <li class="menu-title">Edit Section</li>
      <li>
        <a href="categorie.php" class="<?= basename($_SERVER['PHP_SELF']) == 'categorie.php' ? 'active' : '' ?>">
          <i class="fa-solid fa-list"></i> <span>Categories</span>
        </a>
      </li>
      <li>
        <a href="subcategorie.php" class="<?= basename($_SERVER['PHP_SELF']) == 'subcategorie.php' ? 'active' : '' ?>">
          <i class="fa-solid fa-layer-group"></i> <span>Sub Categories</span>
        </a>
      </li>
      <li>
        <a href="products.php" class="<?= basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : '' ?>">
          <i class="fa-solid fa-box"></i> <span>Products</span>
        </a>
      </li>
            <li>
        <a href="orders.php" class="<?= basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : '' ?>">
          <i class="fa-solid fa-bag-shopping"></i> <span>Orders</span>
        </a>
      </li>

      <!-- Index Page Dropdown -->
      <li class="menu-title dropdown-title" data-dropdown="indexDropdown">
        <span>Homepage edit</span>
        <i class="fa-solid fa-circle-chevron-down"></i>
      </li>
      <ul id="indexDropdown" class="sidebar-dropdown">
        <li>
          <a href="manage_slider.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage_slider.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-images"></i> Manage Slider
          </a>
        </li>
        <li>
          <a href="manage_categories.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage_categories.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-table-cells"></i> Display Categories
          </a>
        </li>
        <li>
          <a href="featured_products.php" class="<?= basename($_SERVER['PHP_SELF']) == 'featured_products.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-star"></i> Featured Product
          </a>
        </li>
        <li>
          <a href="special_offer.php" class="<?= basename($_SERVER['PHP_SELF']) == 'special_offer.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-gift"></i> Special Offer
          </a>
        </li>
      </ul>
    </ul>
  </nav>

  <!-- Bottom controls -->
  <div class="sidebar-footer">
    <a href="logout.php" class="logout-btn">
      <i class="fa-solid fa-right-from-bracket"></i> <span>Sign Out</span>
    </a>
  </div>
</aside>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const toggleBtn = document.querySelector("[data-widget='pushmenu']");
  const sidebar = document.getElementById("sidebar");

  if (toggleBtn) {
    toggleBtn.addEventListener("click", function (e) {
      e.preventDefault();
      sidebar.classList.toggle("collapsed");
    });
  }

  // Dropdown functionality
  const dropdownTitles = document.querySelectorAll(".dropdown-title");
  dropdownTitles.forEach(title => {
    const targetId = title.getAttribute("data-dropdown");
    const dropdown = document.getElementById(targetId);
    title.addEventListener("click", () => {
      dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
      title.querySelector("i").classList.toggle("fa-rotate-180");
    });

    // Auto-expand if any dropdown link is active
    const activeLink = dropdown.querySelector("a.active");
    if (activeLink) {
      dropdown.style.display = "block";
      title.querySelector("i").classList.add("fa-rotate-180");
    }
  });
});
</script>
