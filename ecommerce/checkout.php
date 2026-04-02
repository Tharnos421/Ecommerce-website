<?php
session_start();
include 'config.php';
include 'includes/header.php';

echo "<h2>Checkout</h2>";

if(empty($_SESSION['cart'])) {
    echo "<p>Your cart is empty!</p>";
} else {

    $total = 0;

    foreach($_SESSION['cart'] as $item) {
        $total += $item['price'];
    }

    echo "<h3>Total Amount: $" . $total . "</h3>";
?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required><br><br>
        <input type="text" name="address" placeholder="Delivery Address" required><br><br>
        <button name="place_order">Place Order</button>
    </form>

<?php
    if(isset($_POST['place_order'])) {

        // Save order
        $user_id = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : NULL;

        $order_query = "INSERT INTO orders (user_id, total) VALUES ('$user_id', '$total')";
        mysqli_query($conn, $order_query);

        $order_id = mysqli_insert_id($conn);

        // Save each item
        foreach($_SESSION['cart'] as $item) {
            $name = $item['name'];
            $price = $item['price'];
            $qty = $item['quantity'];

            $item_query = "INSERT INTO order_items (order_id, product_name, price, quantity)
                           VALUES ('$order_id', '$name', '$price', '$qty')";
            mysqli_query($conn, $item_query);
        }

        echo "<p style='color:green;'>Order placed successfully!</p>";

        // Clear cart
        unset($_SESSION['cart']);
    }
}

include 'includes/footer.php';
?>