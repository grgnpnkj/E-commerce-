<?php
include '../conn_db.php'; // database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];
    $status = strtolower($_POST['status']); // convert Active/Inactive to lowercase
// Image Upload
$image_url = "";
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $targetDir = __DIR__ . "/uploads/";   // Full server path
    $relativeDir = "Admin_PHP_codelogic/uploads/"; // Browser path

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($_FILES["image"]["name"]);
    $targetFilePath = $targetDir . $fileName;   // Save on disk
    $image_url = $relativeDir . $fileName;      // Save in DB

    if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
        echo "❌ Failed to upload file.";
    }
}


    // Insert into DB
    $sql = "INSERT INTO products (name, description, price, stock, category_id, image_url, status) 
            VALUES ('$name', '$description', '$price', '$stock', '$category_id', '$image_url', '$status')";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Product added successfully! <a href='view_products.php'>View Products</a>";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
