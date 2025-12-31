<html>
<head><title>save</title></head>
<body>
<?php
include "../db_connect.php";



$customer_name = $_POST['customer_name'];
$product_id    = $_POST['product_id'];
$qty           = (int) $_POST['quantity'];

/*
-------------------------------------------------
1. CREATE CUSTOMER
-------------------------------------------------
*/
$customer = $conn->prepare("INSERT INTO customers (customer_name) VALUES (?)");
$customer->bind_param("s", $customer_name);
$customer->execute();
$customer_id = $customer->insert_id;

/*
-------------------------------------------------
2. CREATE ORDER
-------------------------------------------------
*/
$order = $conn->prepare("INSERT INTO orders (customer_id, order_date) VALUES (?, NOW())");
$order->bind_param("i", $customer_id);
$order->execute();
$order_id = $order->insert_id;

/*
-------------------------------------------------
3. ADD ORDER ITEM
-------------------------------------------------
*/
$item = $conn->prepare("
    INSERT INTO order_items (order_id, product_id, quantity)
    VALUES (?, ?, ?)
");
$item->bind_param("iii", $order_id, $product_id, $qty);
$item->execute();

/*
-------------------------------------------------
4. UPDATE PRODUCT STOCK
-------------------------------------------------
*/
$updateStock = $conn->prepare("
    UPDATE products SET quantity = quantity - ? WHERE product_id = ?
");
$updateStock->bind_param("ii", $qty, $product_id);
$updateStock->execute();

/*
-------------------------------------------------
5. REDIRECT
-------------------------------------------------
*/
header("Location: ../index.php?message=Order+Created");
exit;

?>

</body>
</html>
