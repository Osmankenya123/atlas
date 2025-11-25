<?php
session_start();
$conn = new mysqli("localhost: 3307","root","","College");

if($conn->connect_error){
    die("DB Error: ".htmlspecialchars($conn->connect_error));
}

if(!isset($_SESSION["reset_email"])){
    header("Location: forget_password.php");
    exit();
}

$message = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $pass = trim($_POST["Password"]);
    $confirm = trim($_POST["Confirm"]);

    if(strlen($pass) < 6){
        $message = "<p style='color:red;'>Password must be at least 6 characters.</p>";
    }
    else if($pass != $confirm){
        $message = "<p style='color:red;'>Passwords do not match.</p>";
    }
    else {
        $email = $_SESSION["reset_email"];
        $hashed = password_hash($pass, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE Customer SET Password=? WHERE Email=?");
        $stmt->bind_param("ss", $hashed, $email);

        if($stmt->execute()){
            $message = "<p style='color:green;'>Password reset successful!</p>";
            session_destroy();
            echo "<p><a href='login.php'>Login Now</a></p>";
            exit();
        } else {
            $message = "<p style='color:red;'>Error: ".htmlspecialchars($stmt->error)."</p>";
        }
    }
}
?>
<html>
<body>

<h3>Reset Password</h3>

<?php echo $message; ?>

<form method="POST">
    New Password:<br>
    <input type="password" name="Password" required><br><br>

    Confirm Password:<br>
    <input type="password" name="Confirm" required><br><br>

    <input type="submit" value="Reset Password">
</form>

</body>
</html>
