<?php
$connection = new mysqli('localhost', 'root', '', 'streetzmnl');

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id = $id";
$result = $connection->query($sql);

if ($result->num_rows > 0) {
    echo json_encode($result->fetch_assoc());
} else {
    echo json_encode([]);
}

$connection->close();
?>