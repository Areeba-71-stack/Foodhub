
<?php
require_once "auth_check.php";
require_once "../db.php";

// Total food items
$foodQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM food_items");

if (!$foodQuery) {
    die("Food count error: " . mysqli_error($conn));
}

$foodData = mysqli_fetch_assoc($foodQuery);
$totalFoods = $foodData["total"];

// Total orders
$orderQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");

if (!$orderQuery) {
    die("Order count error: " . mysqli_error($conn));
}

$orderData = mysqli_fetch_assoc($orderQuery);
$totalOrders = $orderData["total"];

// Recent orders
$recentOrders = mysqli_query(
    $conn,
    "SELECT id, customer_name, total_amount, status, created_at
     FROM orders
     ORDER BY id DESC
     LIMIT 5"
);

if (!$recentOrders) {
    die("Recent orders error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>FoodHub Admin Dashboard</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f5f6fa;
    color: #333;
}

.sidebar {
    width: 250px;
    height: 100vh;
    background: #20232e;
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    padding: 25px 18px;
}

.logo {
    font-size: 27px;
    font-weight: bold;
    color: #f39c12;
    margin-bottom: 10px;
}

.sidebar p {
    color: #aaa;
    font-size: 13px;
    margin-bottom: 35px;
}

.sidebar h3 {
    font-size: 12px;
    color: #888;
    margin: 20px 10px 12px;
    text-transform: uppercase;
}

.sidebar a {
    display: block;
    color: #ddd;
    text-decoration: none;
    padding: 13px 12px;
    margin-bottom: 7px;
    border-radius: 6px;
    transition: 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #e67e22;
    color: white;
}

.sidebar a.logout {
    background: #c0392b;
    color: white;
    margin-top: 25px;
}

.sidebar a.logout:hover {
    background: #a93226;
}

.main {
    margin-left: 250px;
    padding: 30px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.topbar h1 {
    font-size: 27px;
}

.admin-label {
    background: white;
    padding: 12px 18px;
    border-radius: 7px;
    box-shadow: 0 2px 8px #ddd;
    font-size: 14px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
    margin-bottom: 30px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
    border-left: 5px solid #e67e22;
}

.card h3 {
    color: #777;
    font-size: 15px;
    margin-bottom: 15px;
}

.card .number {
    font-size: 35px;
    font-weight: bold;
    color: #e67e22;
}

.section {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
    overflow-x: auto;
}

.section h2 {
    margin-bottom: 18px;
    font-size: 21px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th, td {
    padding: 14px 12px;
    border-bottom: 1px solid #eee;
    text-align: left;
    font-size: 14px;
}

th {
    background: #20232e;
    color: white;
}

tr:hover {
    background: #fafafa;
}

.view-btn {
    display: inline-block;
    background: #e67e22;
    color: white;
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 5px;
    font-size: 12px;
}

.view-btn:hover {
    background: #cf711f;
}

.status {
    background: #fff0d6;
    color: #9a5a00;
    padding: 6px 9px;
    border-radius: 5px;
    font-size: 12px;
}

.quick-links {
    margin-top: 25px;
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.quick-links a {
    background: #20232e;
    color: white;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 6px;
}

.quick-links a:hover {
    background: #e67e22;
}

@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .sidebar p {
        margin-bottom: 15px;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    .topbar h1 {
        font-size: 22px;
    }
}
</style>
</head>

<body>

<div class="sidebar">

    <div class="logo">FoodHub</div>

    <p>Admin Control Panel</p>

    <h3>Main Menu</h3>

    <a href="index.php" class="active">Dashboard</a>

    <a href="manage_food.php">Manage Food</a>

    <a href="add_food.php">Add Food</a>

    <a href="manage_orders.php">Manage Orders</a>

    <h3>Website</h3>

    <a href="../index.php">Visit Website</a>

    <a href="logout.php" class="logout">Logout</a>

</div>

<div class="main">

    <div class="topbar">

        <h1>Dashboard Overview</h1>

        <div class="admin-label">
            Welcome,
            <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>
        </div>

    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Food Items</h3>
            <div class="number">
                <?php echo (int)$totalFoods; ?>
            </div>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <div class="number">
                <?php echo (int)$totalOrders; ?>
            </div>
        </div>

    </div>

    <div class="section">

        <h2>Recent Customer Orders</h2>

        <table>

            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Order Date</th>
                <th>Action</th>
            </tr>

            <?php if (mysqli_num_rows($recentOrders) > 0) { ?>

                <?php while ($order = mysqli_fetch_assoc($recentOrders)) { ?>

                    <tr>
                        <td><?php echo (int)$order["id"]; ?></td>

                        <td>
                            <?php echo htmlspecialchars($order["customer_name"]); ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format((float)$order["total_amount"], 2); ?>
                        </td>

                        <td>
                            <span class="status">
                                <?php echo htmlspecialchars($order["status"]); ?>
                            </span>
                        </td>

                        <td>
                            <?php
                            if (
                                empty($order["created_at"]) ||
                                $order["created_at"] == "0000-00-00 00:00:00"
                            ) {
                                echo "Date not available";
                            } else {
                                echo htmlspecialchars($order["created_at"]);
                            }
                            ?>
                        </td>

                        <td>
                            <a class="view-btn"
                               href="order_details.php?id=<?php echo (int)$order["id"]; ?>">
                                View Details
                            </a>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6">No orders found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <div class="quick-links">

        <a href="manage_food.php">Manage Food</a>

        <a href="add_food.php">Add New Food</a>

        <a href="manage_orders.php">View All Orders</a>

    </div>

</div>

</body>
</html>
