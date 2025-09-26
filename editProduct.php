<?php
// Database connection
$connection = new mysqli('localhost', 'root', '', 'streetzmnl');
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Retrieve form data
$id = intval($_POST['productId']);
$name = $_POST['productName'];
$description = $_POST['productDescription'];
$price = floatval($_POST['productPrice']);
$category = $_POST['productCategory'];

// Initialize variables
$image = null;
$targetDir = "uploads/";

// Check if a new image file has been uploaded
if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] == UPLOAD_ERR_OK) {
    // Ensure the target directory exists
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $imageName = uniqid() . "_" . basename($_FILES['productImage']['name']);
    $targetFilePath = $targetDir . $imageName;

    // Move the uploaded file to the target directory
    if (move_uploaded_file($_FILES['productImage']['tmp_name'], $targetFilePath)) {
        // Fetch and delete the current image
        $result = $connection->query("SELECT image FROM products WHERE id=$id");
        if ($result && $row = $result->fetch_assoc()) {
            $oldImage = $row['image'];
            if (!empty($oldImage) && file_exists($oldImage)) {
                unlink($oldImage);
            }
        }
        $image = $targetFilePath; // Use the new image path
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to upload image']);
        exit;
    }
}

// Prepare the SQL statement
$sql = "UPDATE products SET name=?, description=?, price=?, category=?";
$params = ['ssds', $name, $description, $price, $category];

if ($image) {
    $sql .= ", image=?";
    $params[0] .= 's';
    $params[] = $image;
}

$sql .= " WHERE id=?";
$params[0] .= 'i';
$params[] = $id;

// Prepare and execute the statement
$stmt = $connection->prepare($sql);
$stmt->bind_param(...$params);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'category' => $category]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}

// Close the statement and connection
$stmt->close();
$connection->close();
?>
