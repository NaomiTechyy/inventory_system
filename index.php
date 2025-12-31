<?php
include "db_connect.php";
$sql = "SELECT p.product_id, p.product_name, p.price, p.quantity, c.category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.category_id
        ORDER BY p.product_id DESC";
$res = $conn->query($sql);
?>
<!doctype html>
<html>
<head>
  <link rel="stylesheet" href="css/style.css">
  <title>Inventory - Products</title>
</head>
<body>
  <h1>Products</h1>
  <a href="products/add_product_form.php">Add Product</a>
  <a href="order/order_form.php" class="btn">Make Order</a>

  <table border="1" cellpadding="6">
    <tr><th>ID</th><th>Name</th><th>Price</th><th>Qty</th><th>Category</th><th>Actions</th></tr>
    <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['product_id']) ?></td>
        <td><?= htmlspecialchars($row['product_name']) ?></td>
        <td><?= number_format($row['price'],2) ?></td>
        <td><?= $row['quantity'] ?></td>
        <td><?= htmlspecialchars($row['category_name'] ?? 'Unassigned') ?></td>
        <td>
          <a href="products/edit_product.php?id=<?= $row['product_id'] ?>">Edit</a> |
          <a href="products/delete_product.php?id=<?= $row['product_id'] ?>"
             onclick="return confirm('Delete this product?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
