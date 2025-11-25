<?php
$conn = new mysqli("localhost:3307","root","","College");

if($conn->connect_error){
    die("Connection failed: ".htmlspecialchars($conn->connect_error));
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT Full_Name, Email, QR_Code FROM Student WHERE ID=?");
$stmt->bind_param('i',$id);
$stmt->execute();
$stmt->bind_result($name,$email,$qr);
$stmt->fetch();
?>

<html>
<head><title>Registration Complete</title></head>
<body>

<h3>Registration Completed Successfully!</h3>
<p>Name: <?php echo htmlspecialchars($name); ?></p>
<p>Email: <?php echo htmlspecialchars($email); ?></p>

<h4>Your QR Code:</h4>
<img src="<?php echo $qr; ?>" width="200">

<br><br>
<a href="scan.php">Go to QR Scanner</a>

</body>
</html>
