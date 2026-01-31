<?php
header('Content-Type: application/json');
include '../db.php'; // or the path to your DB config file

$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);

$products = [];

while($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

echo json_encode($products);
?>
