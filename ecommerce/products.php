<?php
session_start();
include 'config.php';
include 'includes/header.php';

$result = mysqli_query($conn, "SELECT * FROM products");

echo "<h2>Our Products</h2>";

while($row = mysqli_fetch_assoc($result)) {
?>
    <div style="border:1px solid #ccc; padding:10px; margin:10px; width:220px; display:inline-block;">
        <h3><?php echo $row['name']; ?></h3>
        <p><strong>Category:</strong> <?php echo $row['category']; ?></p>
        <p><strong>Price:</strong> $<?php echo $row['price']; ?></p>
        <p><?php echo $row['description']; ?></p>

        <form method="POST" action="cart.php">
            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
            <input type="hidden" name="product_name" value="<?php echo $row['name']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
            <button type="submit" name="add_to_cart">Add to Cart</button>
        </form>
    </div>
<?php
}

include 'includes/footer.php';
?>