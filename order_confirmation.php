
<?php
require_once "db.php";

$orderId = (int)($_GET["order_id"] ?? 0);

if ($orderId <= 0) {
    die("Invalid order number.");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM orders WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $orderId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$order) {
    die("Order not found.");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT food_name, quantity, price
     FROM order_items
     WHERE order_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $orderId);
mysqli_stmt_execute($stmt);

$itemsResult = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - FoodHub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<section class="hero">
    <h1>Order Placed Successfully!</h1>
    <p>Thank you for ordering from FoodHub.</p>
</section>

<section>
    <h2>Order Details</h2>

    <p>
        <strong>Order Number:</strong>
        <?php echo (int)$order["id"]; ?>
    </p>

    <p>
        <strong>Customer:</strong>
        <?php echo htmlspecialchars($order["customer_name"]); ?>
    </p>

    <p>
        <strong>Email:</strong>
        <?php echo htmlspecialchars($order["customer_email"]); ?>
    </p>

    <p>
        <strong>Delivery Address:</strong>
        <?php echo htmlspecialchars($order["customer_address"]); ?>
    </p>

    <p>
        <strong>Status:</strong>
        <?php echo htmlspecialchars($order["status"]); ?>
    </p>

    <h3>Ordered Items</h3>

    <table border="1" cellpadding="10">
        <tr>
            <th>Food</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Subtotal</th>
        </tr>

        <?php while ($item = mysqli_fetch_assoc($itemsResult)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($item["food_name"]); ?></td>
                <td><?php echo (int)$item["quantity"]; ?></td>
                <td>Rs. <?php echo number_format((float)$item["price"], 2); ?></td>
                <td>
                    Rs.
                    <?php
                    echo number_format(
                        (float)$item["price"] * (int)$item["quantity"],
                        2
                    );
                    ?>
                </td>
            </tr>
        <?php } ?>
    </table>

    <h3>
        Total Amount:
        Rs. <?php echo number_format((float)$order["total_amount"], 2); ?>
    </h3>

    <a href="index.php">Back to FoodHub</a>
</section>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
