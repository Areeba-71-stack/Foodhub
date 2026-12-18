
<?php
require_once "db.php";

$sql = "SELECT * FROM food_items";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FoodHub - Database Menu</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #e85d04;
        }

        .food-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .food-card {
            background: white;
            width: 250px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #ccc;
        }

        .food-card h2 {
            color: #333;
        }

        .price {
            color: #e85d04;
            font-weight: bold;
        }
    </style>
</head>

<body>

<h1>FoodHub Menu</h1>

<div class="food-container">

<?php
if ($result && mysqli_num_rows($result) > 0) {

    while ($food = mysqli_fetch_assoc($result)) {
?>

    <div class="food-card">
        <h2><?php echo htmlspecialchars($food['name']); ?></h2>

        <p>
            <?php echo htmlspecialchars($food['description']); ?>
        </p>

        <p class="price">
            Rs. <?php echo number_format((float)$food['price'], 2); ?>
        </p>
    </div>

<?php
    }

} else {
    echo "<p>No food items found.</p>";
}
?>

</div>

</body>
</html>
