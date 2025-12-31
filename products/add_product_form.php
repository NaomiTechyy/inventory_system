<?php include "../db_connect.php"; 
$cats = $conn->query("SELECT category_id, category_name FROM categories");
?>
<!doctype html>
<html>
<head><title>Add Product</title></head>
<body>
  <h2>Add Product</h2>
  <form action="add_product.php" method="post" id="addProductForm">
    <input name="product_name" required placeholder="Name"><br>
    <input name="price" type="number" step="0.01" required placeholder="Price"><br>
    <input name="quantity" type="number" required placeholder="Quantity"><br>
    <select name="category_id">
      <option value="">--Choose category--</option>
      <?php while($c = $cats->fetch_assoc()): ?>
        <option value="<?= $c['category_id'] ?>"><?= htmlspecialchars($c['category_name']) ?></option>
      <?php endwhile; ?>
    </select><br>
    <button type="submit">Save</button>
  </form>
  <script src="../js/form-validate.js"></script>
</body>
</html>
