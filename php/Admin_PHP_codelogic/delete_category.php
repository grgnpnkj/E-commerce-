<?php
include '../conn_db.php';

if (isset($_POST['category_id'])) {
    $id = (int) $_POST['category_id'];

    $stmt = $conn->prepare("DELETE FROM categories WHERE category_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../../admin_related_(UI)/Dashboard.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
