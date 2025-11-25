<?php
session_start();
$conn = new mysqli("localhost","root","","College");
if($conn->connect_error){ die("DB Error: ".htmlspecialchars($conn->connect_error)); }

// ---------------------- Device Recognition ----------------------
function getDeviceInfo() {
    $ua = $_SERVER['HTTP_USER_AGENT'];
    $device = preg_match('/mobile/i',$ua)?'Mobile':(preg_match('/tablet/i',$ua)?'Tablet':'Desktop');
    $browser = preg_match('/Chrome/i',$ua)?'Chrome':(preg_match('/Firefox/i',$ua)?'Firefox':(preg_match('/Safari/i',$ua)?'Safari':(preg_match('/Edge/i',$ua)?'Edge':'Unknown')));
    $os = preg_match('/Windows/i',$ua)?'Windows':(preg_match('/Android/i',$ua)?'Android':(preg_match('/iPhone/i',$ua)?'iOS':(preg_match('/Mac/i',$ua)?'MacOS':'Unknown')));
    return ['device'=>$device,'browser'=>$browser,'os'=>$os,'ip'=>$_SERVER['REMOTE_ADDR']];
}

// ---------------------- Variables ----------------------
$step = 'login'; // default step
$message = "";

// ---------------------- LOGIN SUBMISSION ----------------------
if(isset($_POST['action']) && $_POST['action']=='login'){
    $Email = filter_var(trim($_POST['Email']), FILTER_VALIDATE_EMAIL);
    $Password = trim($_POST['Password']);

    if(!$Email || empty($Password)){
        $message = "Enter valid email and password.";
    } else {
        $stmt = $conn->prepare("SELECT Full_Name, Password FROM Student WHERE Email=?");
        $stmt->bind_param("s",$Email);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows>0){
            $stmt->bind_result($Full_Name,$HashedPassword);
            $stmt->fetch();
            if(password_verify($Password,$HashedPassword)){
                $_SESSION['user'] = $Full_Name;
                $_SESSION['device_info'] = getDeviceInfo();
                header("Location: welcome.php");
                exit();
            } else { $message = "Incorrect password."; }
        } else { $message = "No account found."; }
        $stmt->close();
    }
}

// ---------------------- FORGOT PASSWORD ----------------------
if(isset($_POST['action']) && $_POST['action']=='forgot'){
    $Email = filter_var(trim($_POST['Email']), FILTER_VALIDATE_EMAIL);
    if(!$Email){ $message = "Enter a valid email."; }
    else{
        $stmt = $conn->prepare("SELECT Email FROM Student WHERE Email=?");
        $stmt->bind_param("s",$Email);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows==0){ $message="No account found."; }
        else{
            $otp = rand(100000,999999);
            $_SESSION['reset_email']=$Email;
            $_SESSION['reset_otp']=$otp;
            $_SESSION['otp_time']=time();
            mail($Email,"Password Reset OTP","Your OTP is: $otp","From:noreply@system.com");
            $step='otp';
        }
        $stmt->close();
    }
}

// ---------------------- VERIFY OTP ----------------------
if(isset($_POST['action']) && $_POST['action']=='verify'){
    $entered = trim($_POST['otp']);
    if(!isset($_SESSION['reset_otp']) || !isset($_SESSION['otp_time'])){ $message="OTP not generated. Start again."; $step='forgot'; }
    elseif(time()-$_SESSION['otp_time']>300){ $message="OTP expired."; $step='forgot'; }
    elseif($entered==$_SESSION['reset_otp']){ $step='reset'; }
    else{ $message="Incorrect OTP."; $step='otp'; }
}

// ---------------------- RESET PASSWORD ----------------------
if(isset($_POST['action']) && $_POST['action']=='reset'){
    $pass = trim($_POST['Password']);
    $confirm = trim($_POST['Confirm']);
    if(strlen($pass)<6){ $message="Password must be at least 6 chars."; $step='reset'; }
    elseif($pass!=$confirm){ $message="Passwords do not match."; $step='reset'; }
    else{
        $email = $_SESSION['reset_email'];
        $hashed = password_hash($pass,PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE Student SET Password=? WHERE Email=?");
        $stmt->bind_param("ss",$hashed,$email);
        if($stmt->execute()){
            session_unset();
            session_destroy();
            $message="<p style='color:green;'>Password reset successful! Login now.</p>";
            $step='login';
        } else { $message="Error: ".htmlspecialchars($stmt->error); $step='reset'; }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Login / Reset Password</title>
<style>
body{font-family:Arial;background:#f3f3f3;margin:0;padding:0;}
.container{width:380px;background:white;padding:25px;margin:70px auto;border-radius:8px;box-shadow:0 0 12px rgba(0,0,0,0.2);}
h2{text-align:center;color:green;margin-bottom:20px;}
input{width:100%;padding:10px;margin:8px 0 15px 0;border-radius:6px;border:1px solid #aaa;}
button{width:100%;padding:12px;background:green;color:white;border:none;border-radius:6px;font-size:16px;cursor:pointer;}
button:hover{background:#0a7c0a;}
a{color:green;text-decoration:none;}
.error{background:#ffc8c8;padding:10px;border-left:5px solid red;margin-bottom:10px;}
.success{background:#c8ffc8;padding:10px;border-left:5px solid green;margin-bottom:10px;}
</style>
</head>
<body>
<div class="container">
<h2>Student System</h2>
<?php if($message){echo "<div class='".(strpos($message,'error')!==false?'error':'success')."'>$message</div>";} ?>

<?php if($step=='login'){ ?>
<form method="POST">
Email:<br><input type="email" name="Email" required><br>
Password:<br><input type="password" name="Password" required><br>
<input type="hidden" name="action" value="login">
<button type="submit">Login</button>
</form>
<p><a href="?step=forgot">Forgot Password?</a></p>
<p>Don’t have an account? <a href="register.php">Register here</a></p>
<?php } ?>

<?php if($step=='forgot'){ ?>
<form method="POST">
Enter your Email to reset password:<br>
<input type="email" name="Email" required><br>
<input type="hidden" name="action" value="forgot">
<button type="submit">Send OTP</button>
</form>
<p><a href="login.php">Back to Login</a></p>
<?php } ?>

<?php if($step=='otp'){ ?>
<form method="POST">
Enter OTP sent to your email:<br>
<input type="number" name="otp" required><br>
<input type="hidden" name="action" value="verify">
<button type="submit">Verify OTP</button>
</form>
<p><a href="?step=forgot">Resend OTP</a></p>
<?php } ?>

<?php if($step=='reset'){ ?>
<form method="POST">
New Password:<br><input type="password" name="Password" required><br>
Confirm Password:<br><input type="password" name="Confirm" required><br>
<input type="hidden" name="action" value="reset">
<button type="submit">Reset Password</button>
</form>
<p><a href="login.php">Back to Login</a></p>
<?php } ?>

</div>
</body>
</html>
