<?php
// Database connection
$conn = new mysqli("localhost:3307", "root", "", "College");
if ($conn->connect_error) {
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}

if (isset($_GET['code'])) {
    $activation_code = $_GET['code'];

    // Check if code exists
    $stmt = $conn->prepare("SELECT * FROM Customer WHERE activation_code = ? AND is_active = 0");
    $stmt->bind_param("s", $activation_code);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // Activate account
        $update = $conn->prepare("UPDATE Customer SET is_active = 1 WHERE activation_code = ?");
        $update->bind_param("s", $activation_code);
        if ($update->execute()) {
            echo "<h3 style='color:green'>Your account has been successfully activated! You can now log in.</h3>";
        } else {
            echo "<h3 style='color:red'>Activation failed. Please try again later.</h3>";
        }
        $update->close();
    } else {
        echo "<h3 style='color:red'>Invalid or expired activation code.</h3>";
    }

    $stmt->close();
} else {
    echo "<h3 style='color:red'>No activation code provided.</h3>";
}

$conn->close();
?>

<html>
<head><title>Customer Registration</title></head>
<body>
<h4>Customer Registration</h4>
<form action="" method="POST">
    Full Name: <br> <input type="text" name="Full_Name" required><br><br>
    Email: <br> <input type="email" name="Email" required><br><br>
    Phone: <br> <input type="text" name="Phone" required><br><br>
    Password: <br> <input type="password" name="Password" required><br><br>
    <input type="submit" value="Register">
</form>
</body>
</html>


