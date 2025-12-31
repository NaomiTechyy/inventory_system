<html>
    <head><title>add product</title></head>

<body>
<?php
include "../db_connect.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];
    $cat = $_POST['category_id'] ?: NULL;

    $stmt = $conn->prepare("INSERT INTO products (product_name, price, quantity, category_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdii", $name, $price, $qty, $cat); 
    // note: if category_id NULL, adjust binding (see note below)
    if ($stmt->execute()) {
        header("Location: ../index.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
</body>
</html>