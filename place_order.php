
<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$name = trim($_POST["customer_name"] ?? "");
$email = trim($_POST["customer_email"] ?? "");
$address = trim($_POST["customer_address"] ?? "");
$cartData = $_POST["cart_data"] ?? "";

if ($name === "" || $email === "" || $address === "") {
    die("Please fill in all customer details.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}

$cart = json_decode($cartData, true);

if (!is_array($cart) || count($cart) === 0) {
    die("Your cart is empty. Please add food items first.");
}

try {
    mysqli_begin_transaction($conn);

    $verifiedItems = [];
    $totalAmount = 0;

    foreach ($cart as $item) {

        $foodId = (int)($item["id"] ?? 0);
        $quantity = (int)($item["quantity"] ?? 0);

        if ($foodId <= 0 || $quantity <= 0 || $quantity > 100) {
            throw new Exception("Invalid food item or quantity.");
        }

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, name, price FROM food_items WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $foodId);
        mysqli_stmt_execute($stmt);

        $foodResult = mysqli_stmt_get_result($stmt);
        $food = mysqli_fetch_assoc($foodResult);

        mysqli_stmt_close($stmt);

        if (!$food) {
            throw new Exception("A selected food item was not found.");
        }

        $price = (float)$food["price"];
        $lineTotal = $price * $quantity;
        $totalAmount += $lineTotal;

        $verifiedItems[] = [
            "id" => (int)$food["id"],
            "name" => $food["name"],
            "price" => $price,
            "quantity" => $quantity
        ];
    }

    // Save main order with current date and time
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO orders
        (user_id, customer_name, customer_email, customer_address,
         total_amount, status, created_at)
        VALUES (NULL, ?, ?, ?, ?, 'Pending', NOW())"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssd",
        $name,
        $email,
        $address,
        $totalAmount
    );

    mysqli_stmt_execute($stmt);

    $orderId = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    // Save order food items
    foreach ($verifiedItems as $item) {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO order_items
            (order_id, food_item_id, food_name, quantity, price)
            VALUES (?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "iisid",
            $orderId,
            $item["id"],
            $item["name"],
            $item["quantity"],
            $item["price"]
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    mysqli_commit($conn);

    header("Location: order_confirmation.php?order_id=" . $orderId);
    exit;

} catch (Throwable $e) {

    mysqli_rollback($conn);

    error_log("FoodHub order error: " . $e->getMessage());

    die(
        "Order save nahi ho saka. Please check your database table settings."
    );
}
?>
