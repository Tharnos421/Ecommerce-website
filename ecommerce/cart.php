<?php
session_start();
include 'includes/header.php';

// Initialize cart
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if(isset($_POST['add_to_cart'])) {
    $item = [
        "id" => $_POST['product_id'],
        "name" => $_POST['product_name'],
        "price" => $_POST['product_price'],
        "quantity" => 1
    ];

    $_SESSION['cart'][] = $item;
}

// Remove item
if(isset($_GET['remove'])) {
    $index = $_GET['remove'];
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

echo "<h2>Your Cart</h2>";

$total = 0;

if(!empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $index => $item) {
        echo "<div style='border:1px solid #ccc; margin:10px; padding:10px;'>";
        echo "<h3>{$item['name']}</h3>";
        echo "<p>Price: $" . $item['price'] . "</p>";
        echo "<a href='cart.php?remove=$index'>Remove</a>";
        echo "</div>";

        $total += $item['price'];
    }

    echo "<h3>Total: $" . $total . "</h3>";
    echo "<a href='checkout.php'>Proceed to Checkout</a>";

} else {
    echo "<p>Your cart is empty.</p>";
}

include 'includes/footer.php';
?>