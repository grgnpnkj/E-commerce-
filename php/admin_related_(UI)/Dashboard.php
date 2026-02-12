<?php
// Step 1: Include your DB connection file
include '../conn_db.php'; // <-- adjust path to your db.php

// Step 2: Fetch categories
$sql = "SELECT category_id, category_name FROM categories";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>NepShop - Your Online Store</title>
  <link rel="stylesheet" href="../../css/index.css">
  <link rel="stylesheet" href="../../css/logout.css">
   <link rel="stylesheet" href="../../css/product&category.css">


<style>
  .modal {
  display: none; 
  position: fixed; 
  z-index: 1000; 
  left: 0; top: 0; width: 100%; height: 100%; 
  overflow: auto; 
  background-color: rgba(0,0,0,0.5); 
}

.modal-content {
  background: #fff;
  margin: 15% auto; 
  padding: 20px; 
  border-radius: 10px; 
  width: 400px; 
  text-align: center;
  position: relative;
}

.modal-content h3 {
  margin-bottom: 15px;
  color: #0d6efd;
}

.modal-content input {
  width: 80%;
  padding: 8px;
  margin-bottom: 15px;
}

.modal-content button {
  padding: 8px 20px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  color: #fff;
}

#editForm button { background: #0d6efd; }
#deleteForm button { margin: 5px; }

.close {
  position: absolute;
  top: 10px; right: 15px;
  font-size: 24px; cursor: pointer;
}

</style>







</head>
<body>

  <div class="page-wrapper">

    <!-- Navigation Bar -->
    <header>
      <div class="logo">NepShop</div>
      <nav>
        <a href="#">Admin Dashboard</a>
        <a href="../Admin_PHP_codelogic/Viewproduct.php">Product Details</a>
        
       
      </nav>
     
     
      <!-- Dark Mode Toggle Button -->
      <button class="dark-mode-toggle" aria-label="Toggle Dark Mode" title="Toggle Dark Mode">
        🌙
      </button>

      <!-- logout Icon Button -->
      <button class="user-icon-button" aria-label="User Account">
        ↩️

      </button>
    </header>

    <!-- Main Content -->
    <main>
      <!-- Your main content here -->
    





      
  <div class="product-popup">
<h2 class="popup-title" style="color: blue;"> Add New Product</h2>


   <button type="button" id="categoryBtn" 
        style="padding: 6px 12px;margin-left: 300px; background: blue; color: white; border: none; border-radius: 4px; cursor: pointer;">
  + Category
</button>

  <form action="../Admin_PHP_codelogic/add_product.php" method="POST" enctype="multipart/form-data" class="product-form">

    <div class="form-group">
      <label for="product_name" style="color: darkgoldenrod;"> Product Name</label>
      <input type="text" id="product_name" name="product_name" placeholder="Enter product name" required>
    </div>

    <div class="form-group">
  <label for="category_id" style="color: darkgoldenrod;"> Category</label>
  <select id="category_id" name="category_id" required>
    <option value="">--Select Category--</option>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<option value='" . $row['category_id'] . "'>" . $row['category_name'] . "</option>";
        }
    } else {
        echo "<option value=''>No categories found</option>";
    }
    ?>
  </select>
</div>


    <div class="form-group">
      <label for="description" style="color: darkgoldenrod;"> Description</label>
      <textarea id="description" name="description" rows="4" placeholder="Enter product details" required></textarea>
    </div>

    <div class="form-group">
      <label for="price" style="color: darkgoldenrod;"> Price</label>
      <input type="number" id="price" name="price" step="0.01" placeholder="0.00" required>
    </div>

    <div class="form-group">
      <label for="stock" style="color: darkgoldenrod;"> Stock Quantity</label>
      <input type="number" id="stock" name="stock" placeholder="Enter stock amount" required>
    </div>

    
    
<div class="form-group">
  <label style="color: darkgoldenrod;">Status</label>
  <div style="display: flex; gap: 15px; margin-top: 5px;">
    <label>
      <input type="radio" name="status" value="Active" checked>
      Active
    </label>
    <label>
      <input type="radio" name="status" value="Inactive">
      Inactive
    </label>
  </div>
</div>



    <div class="form-group">
      <label for="image" style="color: darkgoldenrod;"> Product Image</label>
      <input type="file" id="image" name="image" accept="image/*" required>
    </div>

    <div class="form-group">
      <button type="submit"> Add Product</button>
    </div>
  </form>
</div>





















<div class="category-section" style="max-width: 700px; margin: 50px auto; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 6px 20px rgba(0,0,0,0.1); font-family: 'Segoe UI', Tahoma, sans-serif;">
  <h2 style="color: #0d6efd; margin-bottom: 20px;"> Categories</h2>
  <table style="width:100%; border-collapse: collapse; font-size: 15px;">
    <thead>
      <tr style="background: #0d6efd; color: #fff; text-align: left;">
        <th style="padding: 12px; border-radius: 8px 0 0 0;">ID</th> 
        <th style="padding: 12px;">Category Name</th>
        <th style="padding: 12px; border-radius: 0 8px 0 0;">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $cat_sql = "SELECT * FROM categories ORDER BY category_id DESC";
      $cat_result = $conn->query($cat_sql);

      if ($cat_result->num_rows > 0) {
          while ($cat = $cat_result->fetch_assoc()) {
              echo "<tr style='border-bottom: 1px solid #ddd; transition: background 0.3s;'>
                      <td style='padding: 12px;'>{$cat['category_id']}</td>
                      <td style='padding: 12px;'>{$cat['category_name']}</td>
                      <td style='padding: 12px;'>
                        <button class='edit-btn' data-id='{$cat['category_id']}' data-name='{$cat['category_name']}'>Edit</button>
                        <button class='delete-btn' data-id='{$cat['category_id']}'>Delete</button>
                      </td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='3' style='padding:12px; text-align:center;'>No categories found</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>























    </main>

    <!-- Footer -->
    <footer>
      <p>© 2025 NepShop. All Rights Reserved.</p>
      <div class="footer-links">
       
      </div>
    </footer>

  </div>



<!-- Edit Category Modal -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close" id="editClose">&times;</span>
    <h3>Edit Category</h3>
   <form id="editForm" method="post" action="../Admin_PHP_codelogic/edit_category.php">
      <input type="hidden" name="category_id" id="editCategoryId">
      <label>Category Name:</label>
      <input type="text" name="category_name" id="editCategoryName" required>
      <button type="submit">Save Changes</button>
    </form>
  </div>
</div>


<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
  <div class="modal-content">
    <span class="close" id="deleteClose">&times;</span>
    <h3>Confirm Delete</h3>
    <p>Are you sure you want to delete this category?</p>
    <form id="deleteForm" method="post" action="../Admin_PHP_codelogic/delete_category.php">
      <input type="hidden" name="category_id" id="deleteCategoryId">
      <button type="submit" style="background:#dc3545;">Delete</button>
      <button type="button" id="cancelDelete">Cancel</button>
    </form>
  </div>
</div>














<!-- Popup for Adding Category -->
<div id="categoryPopup" class="popup-overlay" style="display: none;">
  <div class="popup-box">
    <h3 style="margin-bottom: 10px; color: darkblue;">Add New Category</h3>
    
    <form action="../Admin_PHP_codelogic/add_category.php" method="POST">
      <input type="text" name="category_name" placeholder="Enter category name" required
             style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
      
      <div style="margin-top: 15px; display: flex; justify-content: space-between;">
        <button type="submit" style="background: green; color: white; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer;">Save</button>
        <button type="button" id="closeCategoryPopup" style="background: red; color: white; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer;">Cancel</button>
      </div>
    </form>

  </div>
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














   <!-- Linking the JS file -->
   <script src="../../js/index.js"></script>
   <script src="../../js/logout.js"></script>
   <script src="../../js/category.js"></script>
  </body>
  </html>

