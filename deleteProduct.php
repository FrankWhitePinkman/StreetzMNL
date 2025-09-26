<?php
$connection = new mysqli('localhost', 'root', '', 'streetzmnl');

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$id = $_POST['productId'];

$sql = "DELETE FROM products WHERE id=$id";

if ($connection->query($sql) === TRUE) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $connection->error]);
}

$connection->close();
?>