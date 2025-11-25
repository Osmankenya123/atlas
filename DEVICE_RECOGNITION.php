<?php
// -------------------- DATABASE CONNECTION --------------------
$conn = new mysqli("localhost", "root", "", "College");
if ($conn->connect_error) {
    die("Database connection failed: " . htmlspecialchars($conn->connect_error));
}

// -------------------- DEVICE RECOGNITION FUNCTION --------------------
function getDeviceInfo() {
    $ua = $_SERVER['HTTP_USER_AGENT'];

    // Device Type
    if (preg_match('/mobile/i', $ua)) {
        $device = "Mobile";
    } elseif (preg_match('/tablet/i', $ua)) {
        $device = "Tablet";
    } else {
        $device = "Desktop";
    }

    // Browser Detection
    if (preg_match('/Chrome/i', $ua)) {
        $browser = "Chrome";
    } elseif (preg_match('/Firefox/i', $ua)) {
        $browser = "Firefox";
    } elseif (preg_match('/Safari/i', $ua)) {
        $browser = "Safari";
    } elseif (preg_match('/Edge/i', $ua)) {
        $browser = "Microsoft Edge";
    } else {
        $browser = "Unknown";
    }

    // Operating System
    if (preg_match('/Windows/i', $ua)) {
        $os = "Windows";
    } elseif (preg_match('/Android/i', $ua)) {
        $os = "Android";
    } elseif (preg_match('/iPhone/i', $ua)) {
        $os = "iOS";
    } elseif (preg_match('/Mac/i', $ua)) {
        $os = "MacOS";
    } else {
        $os = "Unknown";
    }

    return [
        "device" => $device,
        "browser" => $browser,
        "os" => $os,
        "ip" => $_SERVER["REMOTE_ADDR"]
    ];
}

// -------------------- FORM SUBMISSION --------------------
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['Full_Name']);
    $email = filter_var(trim($_POST['Email']), FILTER_VALIDATE_EMAIL);
    $phone = trim($_POST['Phone']);
    $password = trim($_POST['Password']);

    if (!$email || empty($name) || empty($phone) || empty($password)) {
        $message = "<p class='error'>All fields are required and email must be valid.</p>";
    } else {

        // Hash Password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Get Device Info
        $D = getDeviceInfo();

        // Insert
        $stmt = $conn->prepare("
            INSERT INTO Student (Full_Name, Email, Phone, Password, device_info, browser, os, ip_address)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "ssssssss",
            $name, $email, $phone, $hashedPassword,
            $D['device'], $D['browser'], $D['os'], $D['ip']
        );

        if ($stmt->execute()) {
            $message = "<p class='success'>Registration Successful!</p>";
        } else {
            $message = "<p class='error'>Error: " . htmlspecialchars($stmt->error) . "</p>";
        }
        $stmt->close();
    }
}
?>

<!-- --------------------------------------------------------------
                       HTML + CSS
---------------------------------------------------------------- -->
<!DOCTYPE html>
<html>
<head>
<title>Device-Aware Registration</title>

<style>
body {
    font-family: Arial;
    background: #f3f3f3;
    margin: 0;
    padding: 0;
}

.container {
    width: 380px;
    background: white;
    padding: 25px;
    margin: 70px auto;
    border-radius: 8px;
    box-shadow: 0px 0px 12px rgba(0,0,0,0.2);
}

h2 {
    text-align: center;
    color: green;
    margin-bottom: 20px;
}

input, select {
    width: 100%;
    padding: 11px;
    margin-top: 8px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #aaa;
}

button {
    width: 100%;
    padding: 12px;
    background: green;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #0a7c0a;
}

.success {
    background: #c8ffc8;
    padding: 10px;
    border-left: 5px solid green;
    margin-bottom: 10px;
}

.error {
    background: #ffc8c8;
    padding: 10px;
    border-left: 5px solid red;
    margin-bottom: 10px;
}

.device-box {
    background: #eafbe8;
    padding: 10px;
    border-left: 5px solid green;
    margin-top: 10px;
}
</style>

</head>
<body>

<div class="container">
    <h2>Register</h2>

    <?php echo $message; ?>

    <form method="POST">

        <label>Full Name:</label>
        <input type="text" name="Full_Name" required>

        <label>Email:</label>
        <input type="email" name="Email" required>

        <label>Phone:</label>
        <input type="text" name="Phone" required>

        <label>Password:</label>
        <input type="password" name="Password" required>

        <button type="submit">Register</button>
    </form>

    <!-- SHOW DEVICE INFO TO THE USER -->
    <?php 
        $info = getDeviceInfo();
        echo "
            <div class='device-box'>
            <strong>Your Device Detected:</strong><br>
            Device: {$info['device']} <br>
            Browser: {$info['browser']} <br>
            OS: {$info['os']} <br>
            IP: {$info['ip']}
            </div>
        ";
    ?>
</div>

</body>
</html>
