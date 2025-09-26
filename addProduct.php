<?php
$connection = new mysqli('localhost', 'root', '', 'streetzmnl');

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Get the product details
$name = $_POST['productName'];
$description = $_POST['productDescription'];
$price = $_POST['productPrice'];
$category = $_POST['productCategory'];

// Handle image upload
$image = ''; // Default empty value
if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] === UPLOAD_ERR_OK) {
    $imageTmpName = $_FILES['productImage']['tmp_name'];
    $imageName = $_FILES['productImage']['name'];
    $imagePath = 'uploads/' . $imageName; // Save to 'uploads' directory

    // Move the uploaded file to the desired directory
    if (move_uploaded_file($imageTmpName, $imagePath)) {
        $image = $imagePath; // Store the image path to the database
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to upload image']);
        exit;
    }
} else {
    $image = ''; 
}

// Check for duplicate product name
$checkDuplicate = $connection->prepare("SELECT COUNT(*) FROM products WHERE name = ?");
$checkDuplicate->bind_param("s", $name);
$checkDuplicate->execute();
$checkDuplicate->bind_result($count);
$checkDuplicate->fetch();
$checkDuplicate->close();

if ($count > 0) {
    echo json_encode(['success' => false, 'error' => 'Duplicate product name!']);
    $connection->close();
    exit;
}

// Insert product details into the database
$sql = $connection->prepare("INSERT INTO products (name, description, price, image, category) VALUES (?, ?, ?, ?, ?)");
$sql->bind_param("ssdss", $name, $description, $price, $image, $category);

if ($sql->execute()) {
    echo json_encode(['success' => true, 'category' => $category]);
} else {
    echo json_encode(['success' => false, 'error' => $connection->error]);
}

$sql->close();
$connection->close();
?>
