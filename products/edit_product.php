<?php
include 'db_connect.php';

if (!isset($_GET['id'])) {
  header('Location: index.php');
  exit;
}
$id = (int)$_GET['id'];
$errors = [];

// fetch existing
$stmt = $conn->prepare("SELECT id, name, quantity, price FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
$stmt->close();

if (!$product) {
  header('Location: index.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $quantity = (int)$_POST['quantity'];
  $price = (float)$_POST['price'];

  if ($name === '') { $errors[] = 'Name is required.'; }
  if ($quantity < 0) { $errors[] = 'Quantity cannot be negative.'; }
  if ($price < 0) { $errors[] = 'Price cannot be negative.'; }

  if (empty($errors)) {
    $up = $conn->prepare("UPDATE products SET name = ?, quantity = ?, price = ? WHERE id = ?");
    $up->bind_param("sidi", $name, $quantity, $price, $id);
    if ($up->execute()) {
      header('Location: index.php');
      exit;
    } else {
      $errors[] = 'Update failed: ' . $up->error;
    }
    $up->close();
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Product</title>
  <link rel="stylesheet" href="../css/style.css">
<script src="../js/script.js" defer></script>

</head>
<body>
  <div class="container">
    <h1>Edit Product</h1>
    <a href="index.php" class="btn">← Back</a>

    <?php if ($errors): foreach ($errors as $e): ?>
      <div class="errors"><p><?= htmlspecialchars($e); ?></p></div>
    <?php endforeach; endif; ?>

    <form id="productForm" method="post" onsubmit="return validateProductForm();">
      <label>Name</label>
      <input type="text" name="name" value="<?= htmlspecialchars($product['name']); ?>" required>

      <label>Quantity</label>
      <input type="number" name="quantity" value="<?= htmlspecialchars($product['quantity']); ?>" min="0" required>

      <label>Price (KSH)</label>
      <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($product['price']); ?>" min="0" required>

      <button type="submit" class="btn">Update Product</button>
    </form>
  </div>
</body>
</html>
