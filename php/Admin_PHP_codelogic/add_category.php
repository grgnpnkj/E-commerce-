<?php
require '../conn_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name'] ?? '');

    if (empty($category_name)) {
        die("Category name cannot be empty. <a href='javascript:history.back()'>Go back</a>");
    }

    // Check if category exists
    $stmt = $conn->prepare("SELECT category_id FROM categories WHERE category_name = ?");
    $stmt->bind_param("s", $category_name);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        die("Category already exists. <a href='javascript:history.back()'>Go back</a>");
    }
    $stmt->close();

    // Insert new category
    $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
    $stmt->bind_param("s", $category_name);

    if ($stmt->execute()) {
        echo "Category '$category_name' added successfully. <a href='index.php'>Go back</a>";
    } else {
        echo "Database error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>
