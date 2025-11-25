<?php
require_once "phpqrcode/qrlib.php";  // Include QR library

// Data Connection 
$conn= new mysqli("localhost","root","","College");
if($conn->connect_error) { 
    die("Data Connection failed : ".htmlspecialchars($conn->connect_error));
}

if($_SERVER['REQUEST_METHOD']=='POST') {

    $Full_Name = trim($_POST['Full_Name']);
    $Gender = trim($_POST['Gender']);
    $Email = filter_var(trim($_POST['Email']), FILTER_VALIDATE_EMAIL);
    $Phone = trim($_POST['Phone']);
    $Password = trim($_POST['Password']);

    if(!$Email) { die('Invalid Email address'); }
    if(empty($Full_Name)|| empty($Gender)|| empty($Phone)|| empty($Password))
    { die (" All fields are required"); }

    $HashedPassword = password_hash($Password, PASSWORD_DEFAULT);

    // ---------------------------
    // Create QR Code Data
    // ---------------------------
    $qrText = "Name: $Full_Name\nGender: $Gender\nEmail: $Email\nPhone: $Phone";

    // QR file name
    $qrFileName = "qr_codes/" . time() . "_". rand(1000,9999) . ".png";

    // Generate QR Code
    QRcode::png($qrText, $qrFileName, QR_ECLEVEL_L, 4);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO Student(Full_Name, Gender,Email, Phone,Password, QR_Code) VALUES(?,?,?,?,?,?)");
    $stmt->bind_param('ssssss',$Full_Name,$Gender,$Email,$Phone,$HashedPassword,$qrFileName);

    if($stmt->execute()) {
        header("Location: checkout.php?id=".$stmt->insert_id);
        exit();
    } else { 
        echo "<p style='color:red'> Failed to insert Record:".htmlspecialchars($stmt->error)."</p>";
    }

    $stmt->close();
    $conn->close();
}
?>
