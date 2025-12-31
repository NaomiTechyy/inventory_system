<?php
include "../db_connect.php";

// get products for dropdown
$products = $conn->query("SELECT product_id, product_name, quantity FROM products");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Order</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h2>Create New Order</h2>

<a href="../index.php" class="btn">← Back</a>

<form method="POST" action="save_order.php">

    <label>Customer Name</label>
    <input type="text" name="customer_name" required>

    <label>Email Address</label>
    <input type="email" name="customer_email" required>

    <label>Phone Number</label>
    <input type="text" name="customer_phone" required>

    <label>Select Product</label>
    <select name="product_id" required>
        <option value="">-- Choose Product --</option>
        <?php while ($p = $products->fetch_assoc()): ?>
            <option value="<?= $p['product_id']; ?>">
                <?= $p['product_name']; ?> (In stock: <?= $p['quantity']; ?>)
            </option>
        <?php endwhile; ?>
    </select>

    <label>Quantity</label>
    <input type="number" name="quantity" min="1" required>

    <button type="submit">Place Order</button>
</form>

</body>
</html>
