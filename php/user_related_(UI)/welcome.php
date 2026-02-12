<?php
session_start();

$initials = 'U'; // default

if (!empty($_SESSION['full_name'])) {
    $name = trim($_SESSION['full_name']);
    $parts = explode(" ", $name);
    $initials = '';

    foreach ($parts as $p) {
        if ($p !== '') {
            $initials .= strtoupper($p[0]);
        }
        if (strlen($initials) >= 2) break; // Only 2 letters
    }
}
//above code is for profile icon management for i.e PG 

include '../conn_db.php'; // your database connection file

// Fetch categories
$categoryQuery = "SELECT * FROM categories ORDER BY category_name ASC";
$categoryResult = mysqli_query($conn, $categoryQuery);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>NepShop - Your Online Store</title>
  <link rel="stylesheet" href="../../css/index.css">
  <link rel="stylesheet" href="../../css/logout.css">
  <link rel="stylesheet" href="../../css/Welcome.css">
  <link rel="stylesheet" href="../../css/profilemanagement.css">
  


</head>
<body>

  <div class="page-wrapper">

    <!-- Navigation Bar -->
    <header>
      <div class="logo">NepShop</div>
      <nav>
        <a href="#"></a>
        <a href="#"></a>
        <a href="#"></a>
      </nav>
     
      <div class="search-box">
        <input type="text" placeholder="Search products..." />
        <button>🔍</button>
      </div>

     <!-- Cart Icon -->
<a href="cart.php" class="cart-icon">
    🛒 
    <span class="cart-count">
        <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
    </span>
</a>

     


      <!-- Dark Mode Toggle Button -->
      <button class="dark-mode-toggle" aria-label="Toggle Dark Mode" title="Toggle Dark Mode">
        🌙
      </button>

      <!-- logout Icon Button 
      <button class="user-icon-button" aria-label="User Account">
        ↩️
      
      </button>
        -->

    <div class="profile-wrapper">
    <div class="profile-circle" id="profileBtn">
        <?php echo $initials; ?>
    </div>

    <div class="profile-menu" id="profileMenu">
        <a href="manage_profile.php">Manage My Account</a>
        <a href="my_orders.php">My Orders</a>
        <a href="../user/logout.php" style="color:red;">Logout</a>
    </div>
</div>
 
<style>
  .cart-icon {
  position: relative;
  font-size: 24px;
  margin-right: 15px;
  cursor: pointer;
  text-decoration: none;
  color: black;
}

.cart-icon:hover {
  color: #444;
}

.cart-count {
  position: absolute;
  top: -5px;
  right: -10px;
  background: red;
  color: white;
  padding: 2px 6px;
  border-radius: 50%;
  font-size: 12px;
}

</style>




    </header> 

    <!-- Main Content -->
    <main>
      <!-- Your main content here -->
       <?php 
      while ($category = mysqli_fetch_assoc($categoryResult)) {
        $categoryId = $category['category_id'];
        $categoryName = $category['category_name'];

        echo "<section class='category-section'>";
        echo "<h2>" . htmlspecialchars($categoryName) . "</h2>";

        // Fetch products for this category
        $productQuery = "SELECT * FROM products WHERE category_id = $categoryId AND status = 'active'";
        $productResult = mysqli_query($conn, $productQuery);

        echo "<div class='products-container'>";
        while ($product = mysqli_fetch_assoc($productResult)) {
          echo "<div class='product-card'>";
          echo "<img src='../" . htmlspecialchars($product['image_url']) . "' alt='" . htmlspecialchars($product['name']) . "' />";
          echo "<h3>" . htmlspecialchars($product['name']) . "</h3>";
          echo "<p>" . htmlspecialchars($product['description']) . "</p>";
          echo "<p class='price'>Rs. " . number_format($product['price'], 2) . "</p>";

          //echo "<button class='add-cart'>Add to Cart</button>";
          echo "<form method='POST' action='../user_PHP_codelogic/addtocart.php'>";
          echo "<input type='hidden' name='product_id' value='" . $product['product_id'] . "'>";
          echo "<button type='submit' class='add-cart'>Add to Cart</button>";
          echo "</form>";


          echo "<button class='buy-now'>Buy</button>";
          echo "</div>";
        }
        echo "</div>"; // end products-container
        echo "</section>";
      }
      ?>
    </main>
    <!-- Footer -->
    <footer>
      <p>© 2025 NepShop. All Rights Reserved.</p>
      <div class="footer-links">
       
      </div>
    </footer>

  </div>
  
   

  <!-- Logout Popup -->
<div id="logoutPopup" class="popup-overlay" style="display: none;">
  <div class="popup-box">
    <p class="popup-message" style="color: red;">Do you want to log out?</p>
    <div class="popup-buttons">
      <button id="confirmLogoutBtn">Yes</button>
      <button id="cancelLogoutBtn">Cancel</button>
    </div>
  </div>
</div>


<script>
  const profileBtn = document.getElementById("profileBtn");
const profileMenu = document.getElementById("profileMenu");

profileBtn.addEventListener("click", () => {
    profileMenu.style.display =
        profileMenu.style.display === "block" ? "none" : "block";
});

// Close menu when clicking outside
document.addEventListener("click", function (e) {
    if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
        profileMenu.style.display = "none";
    }
});

</script>




   <!-- Linking the JS file -->
   <script src="../../js/index.js"></script>
   <script src="../../js/logout.js"></script>
  </body>
  </html>

