<?php
$token = $_GET['token'] ?? '';
if (!$token) {
    $message = "❌ Nevažeći link.";
} else {
    $host = 'localhost';
    $db = 'gws_db';
    $user = 'root';
    $pass = '';

    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        $message = "❌ Greška pri konekciji sa bazom.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET is_verified = 1, verification_token = NULL WHERE verification_token = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $message = "✅ Nalog je uspešno aktiviran! Možete se sada <a href='login.php' style='color:orange;'>prijaviti</a>.";
        } else {
            $message = "❌ Token nije validan ili je nalog već aktiviran.";
        }

        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Verifikacija - Global War Strategy</title>
    <link rel="stylesheet" href="gws.css">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon.png">
</head>
<body class="body">

<div class="mainWrapper" style="justify-content:center; margin-top:50px;">
    <div class="content" style="max-width:400px; margin:auto; text-align:center;">
        <h1>Verifikacija naloga</h1>
        <div style="margin-top:20px; font-weight:bold;"><?= $message ?></div>
    </div>
</div>

<div class="footer">
  <p>GWS by Cizmonex © 2025. Sva prava zadržana.</p>
  <a href="contact.php" class="link">Kontakt</a>
</div>

</body>
</html>
