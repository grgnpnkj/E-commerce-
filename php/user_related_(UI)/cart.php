<?php
session_start();
include '../conn_db.php';

// Check if cart is empty
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    echo "<h2>Your cart is empty!</h2>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - NepShop</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .cart-item {
            display: flex;
            gap: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
            border-radius: 10px;
        }

        .cart-item img {
            width: 150px;
            height: auto;
            border-radius: 8px;
        }

        .item-details h3 {
            margin: 0;
        }

        .cart-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .remove-btn {
            background: #ff3b3b;
            color: white;
            padding: 6px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .remove-btn:hover {
            background: #c40000;
        }

        .buy-btn {
            background: #007bff;
            color: white;
            padding: 6px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .buy-btn:hover {
            background: #0056c9;
        }

    </style>
</head>

<body>

<h2>Your Cart</h2>

<?php

foreach ($_SESSION['cart'] as $id) {

    // Fetch full product info
    $query = mysqli_query($conn, "SELECT * FROM products WHERE product_id = $id");
    $p = mysqli_fetch_assoc($query);

    // FIXED → using image_url
    $image = $p['image_url'];

    // folder where images are stored
    $folder = "../Admin_PHP_codelogic/uploads/";

    // If the image file exists
    if (!empty($image) && file_exists($folder . basename($image))) {
        $imgPath = $folder . basename($image);
    } else {
        $imgPath = $folder . "default.png"; // optional fallback
    }

    ?>

    <div class="cart-item">

        <!-- PRODUCT IMAGE -->
        <img src="<?php echo $imgPath; ?>" alt="Product">

        <div class="item-details">
            <h3><?php echo $p['name']; ?></h3>
            <p>Price: Rs. <?php echo $p['price']; ?></p>

            <div class="cart-actions">
                <!-- REMOVE FROM CART -->
                <form action="remove_from_cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $p['product_id']; ?>">
                    <button type="submit" class="remove-btn">Remove</button>
                </form>

                <!-- BUY NOW -->
                <form action="buy.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $p['product_id']; ?>">
                    <button type="submit" class="buy-btn">Buy Now</button>
                </form>
            </div>
        </div>

    </div>

<?php } ?>

</body>
</html>
