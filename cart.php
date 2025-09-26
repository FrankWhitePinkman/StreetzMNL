<?php
header('Content-Type: application/json');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connect to the database
$host = 'localhost';
$dbname = 'shop';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Connection failed: ' . $conn->connect_error]));
}

// Fetch the JSON input
$data = json_decode(file_get_contents("php://input"), true);
$response = ['status' => 'error', 'message' => ''];

// Handle GET request to fetch cart items
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT id, shoeName, shoePrice, shoeSize, shoeQuantity FROM cart";
    $result = $conn->query($sql);
    $items = [];

    if ($result === false) {
        die(json_encode(['status' => 'error', 'message' => 'SQL Error: ' . $conn->error]));
    }

    while ($row = $result->fetch_assoc()) {
        $items[] = [
            'id' => $row['id'],
            'name' => $row['shoeName'],
            'price' => $row['shoePrice'],
            'size' => $row['shoeSize'],
            'quantity' => $row['shoeQuantity']
        ];
    }
    echo json_encode(['status' => 'success', 'items' => $items]);
    $conn->close();
    exit;
}

// Handle POST request to add or delete items from the cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add or update item in the cart
    if (isset($data['name'], $data['size'], $data['quantity'], $data['price'])) {
        $name = $conn->real_escape_string($data['name']);
        $price = $conn->real_escape_string($data['price']);
        $size = $conn->real_escape_string($data['size']);
        $quantity = (int) $conn->real_escape_string($data['quantity']);

        // Validate quantity before inserting or updating
        if ($quantity <= 0) {
            $response['message'] = 'Invalid quantity.';
            echo json_encode($response);
            exit;
        }

        // Check if the item already exists in the cart
        $checkSql = "SELECT id, shoeQuantity FROM cart WHERE shoeName = '$name' AND shoeSize = '$size'";
        $result = $conn->query($checkSql);

        if ($result === false) {
            die(json_encode(['status' => 'error', 'message' => 'SQL Error: ' . $conn->error]));
        }

        if ($result->num_rows > 0) {
            // If the item exists, update the quantity
            $row = $result->fetch_assoc();
            $newQuantity = $row['shoeQuantity'] + $quantity;
            $updateSql = "UPDATE cart SET shoeQuantity = $newQuantity WHERE id = " . $row['id'];

            if ($conn->query($updateSql) === TRUE) {
                $response = ['status' => 'success', 'message' => 'Quantity updated', 'id' => $row['id']];
            } else {
                $response['message'] = 'Error updating quantity: ' . $conn->error;
            }
        } else {
            // If the item does not exist, insert it
            $insertSql = "INSERT INTO cart (shoeName, shoePrice, shoeSize, shoeQuantity) VALUES ('$name', '$price', '$size', '$quantity')";

            if ($conn->query($insertSql) === TRUE) {
                $last_id = $conn->insert_id;
                $response = ['status' => 'success', 'message' => 'Item added', 'id' => $last_id];
            } else {
                $response['message'] = 'Error adding item: ' . $conn->error;
            }
        }
    } else {
        $response['message'] = 'Required fields are missing.';
    }

    // Delete a specific item
    if (isset($data['delete'], $data['id']) && $data['delete'] === true) {
        $id = intval($data['id']);
        $deleteSql = "DELETE FROM cart WHERE id = $id";

        if ($conn->query($deleteSql) === TRUE) {
            $response = ['status' => 'success', 'message' => 'Item deleted'];
        } else {
            $response['message'] = 'Error deleting item: ' . $conn->error;
        }
    }

    // Clear all items from the cart
    if (isset($data['clear_all']) && $data['clear_all'] === true) {
        $clearSql = "TRUNCATE TABLE cart";

        if ($conn->query($clearSql) === TRUE) {
            $response = ['status' => 'success', 'message' => 'Cart cleared'];
        } else {
            $response['message'] = 'Error clearing cart: ' . $conn->error;
        }
    }
}

echo json_encode($response);
$conn->close();
?>
