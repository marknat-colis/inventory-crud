<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM items WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $item_name = $_POST['item_name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $sql = "UPDATE items 
            SET item_name='$item_name',
                quantity='$quantity',
                price='$price'
            WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Item</title>
</head>
<body>

<h2>Update Item</h2>

<form method="POST">
    Item Name:<br>
    <input type="text" name="item_name" value="<?php echo $row['item_name']; ?>" required><br><br>

    Quantity:<br>
    <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" required><br><br>

    Price:<br>
    <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>