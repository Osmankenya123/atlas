<?php

require 'vendor/autoload.php'; // Make sure PHPMailer is installed via Composer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Database Connection 
$conn = new mysqli("localhost:3307", "root", "", "College");
if ($conn->connect_error) {
    die("Data Connection failed: " . htmlspecialchars($conn->connect_error));
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Variables
    $Full_Name = trim($_POST['Full_Name']);
    $Email=filter_var(trim($_POST['Email']), FILTER_VALIDATE_EMAIL);
    $Phone=trim($_POST['Phone']);
    $Password=trim($_POST['Password']);

    if (!$Email) {
        die("<p style='color:red'>Invalid email format.</p>");
    }

    // Password Hashing 
    $HashedPassword=password_hash($Password, PASSWORD_DEFAULT);

    // Check for duplicate Email
    $check = $conn->prepare("SELECT * FROM Student WHERE Email = ?");
    $check->bind_param("s", $Email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        die("<p style='color:red'>Email already registered. Please use a different email.</p>");
    }
    $check->close();

    // Generate activation code
    $activation_code = bin2hex(random_bytes(16));

    // Insert into database with activation code and inactive status

$is_active = 0; // account inactive by default
$stmt = $conn->prepare("INSERT INTO Student(Full_Name, Email, Phone, Password, activation_code, is_active) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param('sssssi', $Full_Name, $Email, $Phone, $HashedPassword, $activation_code, $is_active);

    if ($stmt->execute()) {
        echo "<p style='color:green'>Record inserted successfully! A confirmation email has been sent.</p>";

        // Send Activation Email
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = "smtp.gmail.com";
            $mail->SMTPAuth = true;
            $mail->Username = "YOUR_GMAIL_ADDRESS@gmail.com"; // replace
            $mail->Password = "YOUR_APP_PASSWORD"; // use app password, not your real password
            $mail->SMTPSecure = "tls";
            $mail->Port = 587;

            $mail->setFrom("YOUR_GMAIL_ADDRESS@gmail.com", "College Admin");
            $mail->addAddress($Email, $Full_Name);
            $mail->isHTML(true);
            $mail->Subject = "Confirm Your Registration";

            $activation_link = "http://localhost/Php_University/activation.php?code=$activation_code";
            $mail->Body = "
                <h3>Hello, $Full_Name</h3>
                <p>Thank you for registering. Please click the link below to activate your account:</p>
                <p><a href='$activation_link'>$activation_link</a></p>
            ";

            $mail->send();
        } catch (Exception $e) {
            echo "<p style='color:red'>Mailer Error: {$mail->ErrorInfo}</p>";
        }

    } else {
        echo "<p style='color:red'>Failed to insert record: " . htmlspecialchars($stmt->error) . "</p>";
    }

    $stmt->close();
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

