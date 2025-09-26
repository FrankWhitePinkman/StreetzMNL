<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // CONNECT SA USER_REGISTRATION DATABASE //
    $servername = "localhost";
    $username = "root"; 
    $password_db = "";
    $dbname = "user_registration";
    $conn = new mysqli($servername, $username, $password_db, $dbname);

    // PREPARE THE SQL STATEMENT PARA MAKITA SI USER DUN SA TABLE //
    $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // IF STATEMENT PAG NAKITA SI USER DUN SA TABLE //
    // IF ELSE STATEMENT DIN PAG SUCCESSFUL OR FAILED //
    // JSCRIPT INSIDE SA ECHO PARA LESS HASSLE AND ALSO FOR THE ALERT FUNCTION //
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        // TIGNAN KUNG NAG MATCH YUNG PASSWORD //
        if (password_verify($password, $hashed_password)) {
            echo "<script>
                    alert('Successfully Logged In');
                    window.location.href = 'shop.html';
                  </script>";
        } else {
            echo "<script>
                    alert('Failed to log in: Invalid password');
                    window.history.back();
                  </script>";
        }
    } else {
        echo "<script>
                alert('Failed to log in: No user found with that email');
                window.history.back();
              </script>";
    }

    $stmt->close();
    $conn->close();
}
?>