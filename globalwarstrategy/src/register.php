<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

$host = 'localhost';
$db = 'gws_db';
$user = 'root';
$pass = '';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        $message = "❌ Greška pri konekciji.";
    } else {
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!$username || !$email || !$password) {
            $message = "⚠️ Nedostaju podaci.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "⚠️ Neispravan email format.";
        } else {
            $allowed_domains = ['gmail.com', 'outlook.com', 'yahoo.com', 'hotmail.com'];
            $domain = strtolower(substr(strrchr($email, "@"), 1));
            if (!in_array($domain, $allowed_domains)) {
                $message = "⚠️ Email domen nije podržan.";
            } else {
                $passwordHash = password_hash($password, PASSWORD_BCRYPT);
                $token = bin2hex(random_bytes(16));

                $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash, verification_token) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $username, $email, $passwordHash, $token);

                try {
                    $stmt->execute();

                    $mail = new PHPMailer(true);
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'fbstudiosdev@gmail.com';
                    $mail->Password = 'xmifmsnddfiqogdx';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom('noreply@gws.com', 'Global War Strategy');
                    $mail->addAddress($email, $username);

                    $mail->isHTML(true);
                    $mail->Subject = "$username, Dobrodošli u GWS!";
                    $mail->Body = "
                        <h2>Uspešno ste se registrovali</h2>
                        <p>Da biste aktivirali nalog, kliknite na link ispod:</p>
                        <p><a href='http://localhost/globalws/src/verify.php?token=$token'>Aktiviraj nalog</a></p>
                        <hr>
                        <p>Korisničko ime: <strong>$username</strong></p>
                        <p>Lozinka: <strong>$password</strong></p>
                        <hr>
                        <h1>Ugodnu igru vam želimo!</h1>
                    ";
                    $mail->AltBody = "Aktivirajte nalog ovim linkom: http://localhost/globalws/src/verify.php?token=$token";

                    $mail->send();
                    $message = "✅ Uspešna registracija! Proverite email da aktivirate nalog.";
                } catch (Exception $e) {
                    $message = "❌ Mejl nije poslat. Greška: {$mail->ErrorInfo}";
                }
                $stmt->close();
            }
        }
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Registracija - Global War Strategy</title>
    <link rel="stylesheet" href="gws.css">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon.png">
</head>
<body class="body">

<div class="mainWrapper" style="justify-content:center; margin-top:50px;">
    <div class="content" style="max-width:400px; margin:auto; text-align:center;">
        <h1>Registracija</h1>

        <?php if (!empty($message)): ?>
            <div style="margin-bottom:15px; color:lightgreen; font-weight:bold;"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div style="margin-bottom:10px; text-align:left;">
                <label for="username">Korisničko ime</label>
                <input type="text" id="username" name="username" class="textbox" required>
            </div>

            <div style="margin-bottom:10px; text-align:left;">
                <label for="email">E-mail adresa</label>
                <input type="email" id="email" name="email" class="textbox" required>
            </div>

            <div style="margin-bottom:10px; text-align:left;">
                <label for="password">Lozinka</label>
                <input type="password" id="password" name="password" class="textbox" required>
            </div>

            <input type="submit" class="button" value="Registruj se">
        </form>

        <p style="margin-top:15px;">Već imate nalog? <a href="login.php">Prijavite se ovde</a></p>
    </div>
</div>

<div class="footer">
  <p>GWS by Cizmonex © 2025. Sva prava zadržana.</p>
  <a href="contact.php" class="link">Kontakt</a>
</div>

</body>
</html>
