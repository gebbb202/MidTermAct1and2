<?php

echo "<h1>Gadget Grove Catalog</h1>";


echo "<h2>Task 1: Basic Product List</h2>";

$productNames = ["Wireless Mouse", "Mechanical Keyboard", "USB-C Hub", "Portable Speaker", "Webcam"];
$productPrices = [60.99, 70.99, 61, 39.99,];

echo "<p>Available products: " . implode(", ", $productNames) . "</p>";
echo "<p>Cheapest product price: ₱" . $productPrices[0] . "</p>";
echo "<p>Most expensive product price: ₱" . $productPrices[count($productPrices) - 1] . "</p>";

echo "<hr>";

echo "<h2>Task 2: Detailed Product View</h2>";

$keyboard = [
    "name" => "Mechanical Keyboard",
    "price" => 70.99, 
    "brand" => "TechMaster", 
    "inStock" => true,
    "description" => "A high-quality mechanical keyboard for serious typists and gamers.",
];

echo "<p>Product: " . $keyboard["name"] . "</p>";
echo "<p>Brand: " . $keyboard["brand"] . "</p>";
echo "<p>Price: ₱" . $keyboard["price"] . "</p>";
echo "<p>In Stock: " . ($keyboard["inStock"] ? "Yes" : "No") . "</p>";

$keyboard["warranty"] = "2 years";
echo "<p>Warranty: " . $keyboard["warranty"] . "</p>";

echo "<hr>";


echo "<h2>Task 3: Full Catalog</h2>";

$catalog = [
    [
        "id" => 1,
        "name" => "Mouse",
        "price" => 60.99, 
        "inStock" => true
    ],
    [
        "id" => 2,
        "name" => "Ryzen Keyboard",
        "price" => 89.99, 
        "inStock" => true
    ],
    [
        "id" => 3,
        "name" => "Motherboard",
        "price" => 61, 
        "inStock" => false
    ],
    [
        "id" => 4,
        "name" => "Wireless Headset",
        "price" => 40.50, 
        "inStock" => true
    ]
];

echo "<ul>";
foreach ($catalog as $product) {
    echo "<li>" . $product["name"] . " - Price: ₱" . number_format($product["price"], 2) . "</li>";
}
echo "</ul>";

?>