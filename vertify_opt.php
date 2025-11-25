<?php
session_start();

$message = "";

if(!isset($_SESSION["reset_email"])){
    header("Location: forget_password.php");
    exit();
}

if(isset($_GET['sent'])){
    echo "<p style='color:green;'>OTP sent to your email.</p>";
}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $entered = trim($_POST["otp"]);
    $saved   = $_SESSION["reset_otp"];
    $time    = $_SESSION["otp_time"];

    // OTP Expires after 5 Minutes
    if(time() - $time > 300){
        $message = "<p style='color:red;'>OTP expired. Request again.</p>";
    }
    else if($entered == $saved){
        header("Location: reset_password.php");
        exit();
    } else {
        $message = "<p style='color:red;'>Incorrect OTP.</p>";
    }
}
?>
<html>
<body>

<h3>Verify OTP</h3>

<?php echo $message; ?>

<form method="POST">
    Enter OTP:<br>
    <input type="number" name="otp" required><br><br>

    <input type="submit" value="Verify OTP">
</form>

</body>
</html>
