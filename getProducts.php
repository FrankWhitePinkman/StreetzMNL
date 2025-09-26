<?php
$connection = new mysqli('localhost', 'root', '', 'streetzmnl');

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Check if a category is set in the request
$category = isset($_GET['category']) ? $connection->real_escape_string($_GET['category']) : '';

// Prepare the SQL query
$sql = "SELECT * FROM products";
if ($category) {
    $sql .= " WHERE category='$category'";
}

$result = $connection->query($sql);

// Initialize an array to hold products
$products = [];

// Fetch products from the database
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Return the products as JSON
header('Content-Type: application/json');
echo json_encode($products);

$connection->close();
?>