<!DOCTYPE html>
<html>
<head>
    <title>QR Code Scanner</title>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body>

<h3>Scan Student QR Code</h3>

<div id="reader" style="width:300px"></div>
<div id="result"></div>

<script>
    function onScanSuccess(decodedText) {
        document.getElementById('result').innerHTML = 
            "<h4>QR Code Data:</h4><pre>" + decodedText + "</pre>";
    }

    const html5QrCode = new Html5Qrcode("reader");

    html5QrCode.start(
        { facingMode: "environment" },
        {
            fps: 10,
            qrbox: 250
        },
        onScanSuccess
    ).catch(err => {
        console.log("Scanner failed", err);
    });
</script>

</body>
</html>
