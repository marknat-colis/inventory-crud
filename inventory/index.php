<?php
include 'db.php';

if (isset($_POST['submit'])) {

    $item_name = $_POST['item_name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $sql = "INSERT INTO items (item_name, quantity, price)
            VALUES ('$item_name', '$quantity', '$price')";

    mysqli_query($conn, $sql);

    header("Location: list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Item</title>
</head>
<body>

<h2>Add New Item</h2>

<form method="POST">
    Item Name:<br>
    <input type="text" name="item_name" required><br><br>

    Quantity:<br>
    <input type="number" name="quantity" required><br><br>

    Price:<br>
    <input type="number" step="0.01" name="price" required><br><br>

    <button type="submit" name="submit">Add Item</button>
</form>

<br>
<a href="list.php">View All Items</a>

</body>
</html>