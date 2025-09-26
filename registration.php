<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and trim input values
    $email = trim($_POST['email'] ?? '');
    $confirm_email = trim($_POST['confirm_email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $zip = trim($_POST['zip'] ?? '');
    $address = trim($_POST['address'] ?? '');

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Connect to the database
    $servername = "localhost";
    $username = "root";
    $password_db = "";
    $dbname = "user_registration";
    $conn = new mysqli($servername, $username, $password_db, $dbname);

    if ($conn->connect_error) {
        echo "<script>
                alert('Database connection failed!');
                window.location.href = 'index.html#registerModal';
              </script>";
        exit;
    }

    // Insert data into the database
    $stmt = $conn->prepare("INSERT INTO users (email, password, phone, zip, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $email, $hashed_password, $phone, $zip, $address);

    if ($stmt->execute()) {
        echo "<script>
                alert('Registration successful!');
                window.location.href = 'index.html';
              </script>";
    } else {
        echo "<script>
                alert('Registration failed! Please try again.');
                window.location.href = 'index.html#registrationModal';
              </script>";
    }

    $stmt->close();
    $conn->close();
}
?>
