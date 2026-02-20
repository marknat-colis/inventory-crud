<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM items WHERE id=$id";
mysqli_query($conn, $sql);

header("Location: list.php");
?>