<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
include_once 'dbconnect.php';

$query = "
SELECT id, name, price, promo, description, images, stock, vendors, category 
FROM product_items
";

$stat = $conn->prepare($query);

if (!$stat) {
    echo json_encode([
        "status" => false,
        "message" => $conn->error
    ]);
    exit;
}

$stat->execute();

$stat->bind_result(
    $id,
    $name,
    $price,
    $promo,
    $description,
    $images,
    $stock,
    $vendors,
    $category
);

$data = [];

while ($stat->fetch()) {
    $data[] = [
        "id" => $id,
        "name" => $name,
        "price" => $price,
        "promo" => $promo,
        "description" => $description,
        "images" => $images,
        "stock" => $stock,
        "vendors" => $vendors,
        "category" => $category
    ];
}

echo json_encode([
    "status" => true,
    "data" => $data
]);

$stat->close();
$conn->close();