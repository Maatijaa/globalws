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

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    echo "Greška pri konekciji.";
    exit();
}

$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!$username || !$email || !$password) {
    echo "Nedostaju podaci.";
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Neispravan email format.";
    exit();
}

$allowed_domains = ['gmail.com', 'outlook.com', 'yahoo.com', 'hotmail.com'];
$domain = strtolower(substr(strrchr($email, "@"), 1));
if (!in_array($domain, $allowed_domains)) {
    echo "Email domen nije podržan.";
    exit();
}

$passwordHash = password_hash($password, PASSWORD_BCRYPT);
$token = bin2hex(random_bytes(16));

$stmt = $conn->prepare("INSERT INTO users (username, email, password_hash, verification_token) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $username, $email, $passwordHash, $token);

try {
    $stmt->execute();

    $mail = new PHPMailer(true);

    try {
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
        $mail->Subject = "$username, Dobrodosli u GWS!";
        $mail->Body = "
            <h2>Uspešno ste se registrovali</h2>
            <p>Da biste aktivirali nalog, kliknite na link ispod:</p>
            <p><a href='http://localhost/globalws/src/verify.php?token=$token'>Aktiviraj nalog</a></p>
            <hr>
            <p>Korisničko ime: <strong>$username</strong></p>
            <p>Lozinka: <strong>$password</strong></p>
            <hr>
            <h1>Ugodnu igru vam zelimo!</h1>
        ";
        $mail->AltBody = "Uspešno ste se registrovali. Aktivirajte nalog ovim linkom: https://tvoj-sajt.com/verify.php?token=$token";

        $mail->send();
        echo "success";
    } catch (Exception $e) {
        echo "Mejl nije poslat. Greška: {$mail->ErrorInfo}";
    }

} catch (mysqli_sql_exception $e) {
    echo "Greška: " . $e->getMessage();
}

$stmt->close();
$conn->close();
?>