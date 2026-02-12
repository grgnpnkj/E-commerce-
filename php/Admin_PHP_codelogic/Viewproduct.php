<?php
include '../conn_db.php';

// --- Handle Edit (Update Product) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = $_POST['product_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE products 
        SET name=?, description=?, price=?, stock=?, category_id=?, status=? 
        WHERE product_id=?");
    $stmt->bind_param("ssdiisi", $name, $description, $price, $stock, $category, $status, $id);
    $stmt->execute();
    $stmt->close();
}

// --- Handle Delete Product ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = $_POST['product_id'];
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// --- Fetch Products ---
$products = $conn->query("SELECT p.*, c.category_name 
                          FROM products p 
                          JOIN categories c ON p.category_id=c.category_id");

// --- Fetch Categories (for edit popup) ---
$categories = $conn->query("SELECT * FROM categories");
$categories_arr = [];
while($c = $categories->fetch_assoc()){ $categories_arr[] = $c; }
?>

<!DOCTYPE html>
<html>
<head>
  <title>Products</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    table, th, td { border: 1px solid #ccc; }
    th, td { padding: 10px; text-align: center; }
    th { background: #f4f4f4; }

    /* Popup Overlay */
    .modal { display: none; position: fixed; top:0; left:0; width:100%; height:100%; 
             background: rgba(0,0,0,0.6); justify-content: center; align-items: center; }
    .modal-content { background: #fff; border-radius: 8px; padding: 20px; width: 400px; max-height: 90%; overflow-y: auto; }
    .modal h2 { margin-top: 0; }
    .close { float: right; font-size: 20px; cursor: pointer; }

    /* Small centered edit popup */
    #editModal .modal-content { width: 450px; }

    /* Vertical Delete popup */
    #deleteModal .modal-content { width: 300px; text-align: center; }
    #deleteModal button { display: block; width: 100%; margin: 10px 0; padding: 10px; border: none; border-radius: 5px; cursor: pointer; }
    #deleteModal .yes { background: #e74c3c; color: white; }
    #deleteModal .no { background: #95a5a6; color: white; }
    
    input, select, textarea { width: 100%; padding: 8px; margin: 5px 0 15px 0; border: 1px solid #ccc; border-radius: 4px; }
    button { padding: 8px 12px; border: none; border-radius: 4px; cursor: pointer; }
    .edit-btn { background: #3498db; color: white; }
    .delete-btn { background: #e74c3c; color: white; }
  </style>
</head>
<body>
<h2> Product List</h2>
<table>
  <tr>
    <th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Category</th><th>Status</th><th>Action</th>
  </tr>
  <?php while($row = $products->fetch_assoc()){ ?>
  <tr>
    <td><?= $row['product_id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td>Rs. <?= number_format($row['price'], 2) ?></td>
    <td><?= $row['stock'] ?></td>
    <td><?= $row['category_name'] ?></td>
    <td><?= ucfirst($row['status']) ?></td>
    <td>
      <button class="edit-btn" onclick='openEdit(<?= json_encode($row) ?>)'> Edit</button>
      <button class="delete-btn" onclick="openDelete(<?= $row['product_id'] ?>)"> Delete</button>
    </td>
  </tr>
  <?php } ?>
</table>

<!-- Edit Popup -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('editModal')">&times;</span>
    <h2> Edit Product</h2>
    <form id="editForm" method="post" action="">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="product_id" id="edit_id">
      <label>Name:</label>
      <input type="text" name="name" id="edit_name" required>
      <label>Description:</label>
      <textarea name="description" id="edit_description"></textarea>
      <label>Price:</label>
      <input type="number" step="0.01" name="price" id="edit_price" required>
      <label>Stock:</label>
      <input type="number" name="stock" id="edit_stock" required>
      <label>Category:</label>
      <select name="category_id" id="edit_category">
        <?php foreach($categories_arr as $c){ ?>
          <option value="<?= $c['category_id'] ?>"><?= $c['category_name'] ?></option>
        <?php } ?>
      </select>
      <label>Status:</label>
      <select name="status" id="edit_status">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
      </select>
      <button type="submit" style="background:#2ecc71;color:white;"> Update</button>
    </form>
  </div>
</div>

<!-- Delete Popup -->
<div id="deleteModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('deleteModal')">&times;</span>
    <h2> Confirm Delete</h2>
    <p>Do you really want to delete this product?</p>
    <form id="deleteForm" method="post" action="">
      <input type="hidden" name="action" value="delete">
      <input type="hidden" name="product_id" id="delete_id">
      <button type="submit" class="yes">Delete</button>
      <button type="button" class="no" onclick="closeModal('deleteModal')"> Cancel</button>
    </form>
  </div>
</div>

<script>
function openEdit(product){
  document.getElementById('edit_id').value = product.product_id;
  document.getElementById('edit_name').value = product.name;
  document.getElementById('edit_description').value = product.description;
  document.getElementById('edit_price').value = product.price;
  document.getElementById('edit_stock').value = product.stock;
  document.getElementById('edit_category').value = product.category_id;
  document.getElementById('edit_status').value = product.status;
  document.getElementById('editModal').style.display = 'flex';
}
function openDelete(id){
  document.getElementById('delete_id').value = id;
  document.getElementById('deleteModal').style.display = 'flex';
}
function closeModal(id){
  document.getElementById(id).style.display = 'none';
}
</script>
</body>
</html>
