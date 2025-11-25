<?php
session_start();
$conn = new mysqli("localhost","root","","College");

if($conn->connect_error){
    die("DB Error: ".htmlspecialchars($conn->connect_error));
}

$message="";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = filter_var(trim($_POST['Email']), FILTER_VALIDATE_EMAIL);

    if(!$email){
        $message = "<p style='color:red;'>Enter a valid email.</p>";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT Email FROM Customer WHERE Email=?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows == 0){
            $message = "<p style='color:red;'>No account found.</p>";
        } else {
            // Generate OTP
            $otp = rand(100000,999999);

            // Store OTP in session for next page
            $_SESSION["reset_email"] = $email;
            $_SESSION["reset_otp"]   = $otp;
            $_SESSION["otp_time"]    = time();

            // EMAIL the OTP (PHP mail)
            $subject = "Your Password Reset OTP";
            $body = "Your OTP for resetting your password is: $otp";
            $headers = "From: noreply@system.com";

            mail($email,$subject,$body,$headers);

            header("Location: verify_otp.php?sent=1");
            exit();
        }
    }
}
?>
<html>
<body>
<h3>Forgot Password</h3>

<?php echo $message; ?>

<form method="POST">
    Enter Email:<br>
    <input type="email" name="Email" required><br><br>
    <input type="submit" value="Send OTP">
</form>

<p><a href="login.php">Back to Login</a></p>

</body>
</html>
