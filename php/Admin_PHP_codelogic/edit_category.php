<?php
include '../conn_db.php';

if(isset($_POST['category_id'], $_POST['category_name'])) {
    $id = (int) $_POST['category_id'];
    $name = trim($_POST['category_name']);
    
    $stmt = $conn->prepare("UPDATE categories SET category_name=? WHERE category_id=?");
    $stmt->bind_param("si", $name, $id);

    if ($stmt->execute()) {
        header("Location: ../../admin_related_(UI)/Dashboard.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>
