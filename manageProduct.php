<?php
$connection = new mysqli('localhost', 'root', '', 'streetzmnl');

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$response = ['success' => false, 'message' => 'An error occurred.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete Product
    if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
        $id = $_POST['id'];
        $sql = "DELETE FROM products WHERE id = ?";

        // Prepared statement
        $stmt = $connection->prepare($sql);
        $stmt->bind_param('i', $id);  // 'i' for integer
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = "Product deleted successfully.";
        } else {
            $response['message'] = "Error deleting product: " . $stmt->error;
        }
        $stmt->close();
    } else {
        // Add or Update Product
        $id = $_POST['productId'] ?? null;
        $name = $_POST['productName'] ?? null;
        $description = $_POST['productDescription'] ?? null;
        $price = $_POST['productPrice'] ?? null;
        $category = $_POST['productCategory'] ?? null;

        // Validate required fields
        if ($name && $description && $price !== null && $category) {
            // Image handling
            $image = null;
            if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] == UPLOAD_ERR_OK) {
                // Validate image (e.g., check file type, size, etc.)
                $targetDir = "uploads/";
                $imageName = uniqid() . "_" . basename($_FILES['productImage']['name']); // Avoid filename conflicts
                $targetFilePath = $targetDir . $imageName;

                // Move file to target directory
                if (move_uploaded_file($_FILES['productImage']['tmp_name'], $targetFilePath)) {
                    $image = $targetFilePath; // New image path
                } else {
                    $response['message'] = "Failed to upload image.";
                    echo json_encode($response);
                    exit;
                }
            }

            // Update or Insert SQL
            if ($id) {
                // Update Product
                $sql = "UPDATE products SET name=?, description=?, price=?, category=?";
                if ($image) {
                    $sql .= ", image=?";
                }
                $sql .= " WHERE id=?";

                // Prepared statement for update
                $stmt = $connection->prepare($sql);
                if ($image) {
                    $stmt->bind_param('ssdsisi', $name, $description, $price, $category, $image, $id);
                } else {
                    $stmt->bind_param('ssdsii', $name, $description, $price, $category, $id);
                }

                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = "Product updated successfully.";
                } else {
                    $response['message'] = "Error updating product: " . $stmt->error;
                }
                $stmt->close();
            } else {
                // Add New Product
                $sql = "INSERT INTO products (name, description, price, image, category) VALUES (?, ?, ?, ?, ?)";
                $stmt = $connection->prepare($sql);
                if ($image) {
                    $stmt->bind_param('ssdsd', $name, $description, $price, $image, $category);
                } else {
                    $stmt->bind_param('ssds', $name, $description, $price, $category);
                }

                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = "Product added successfully.";
                } else {
                    $response['message'] = "Error adding product: " . $stmt->error;
                }
                $stmt->close();
            }
        } else {
            $response['message'] = "Missing required fields: name, description, price, and category.";
        }
    }
}

$connection->close();
echo json_encode($response);
?>