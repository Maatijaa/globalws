<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$successMsg = "";
$errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim(htmlspecialchars($_POST['name']));
    $email = trim(htmlspecialchars($_POST['email']));
    $discord = trim(htmlspecialchars($_POST['discord'] ?? ''));
    $message = trim(htmlspecialchars($_POST['message']));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "Uneli ste nevalidan email!";
    }
    elseif (strlen($message) < 10) {
        $errorMsg = "Poruka mora imati najmanje 10 karaktera!";
    }
    elseif ($discord && !preg_match('/^.{2,32}#\d{4}$/', $discord)) {
        $errorMsg = "Discord username nije u ispravnom formatu (npr. Paradoxer#8391)!";
    } 
    else {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'fbstudiosdev@gmail.com';
            $mail->Password = 'xmifmsnddfiqogdx';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('noreply@gws.com', 'Global War Strategy - Podrska');
            $mail->addAddress('fbstudiosdev@gmail.com', 'GWS Podrska');

            $mail->isHTML(true);
            $mail->Subject = "Nova poruka od $name";
            $mail->Body    = "<h2>Nova poruka sa kontakt forme</h2>
                              <p><strong>Ime:</strong> $name</p>
                              <p><strong>Email:</strong> $email</p>
                              <p><strong>Discord:</strong> ".($discord ? $discord : 'nije unet')."</p>
                              <p><strong>Poruka:</strong><br>$message</p>";

            $mail->send();
            $successMsg = "Poruka je uspešno poslata!";
        } catch (Exception $e) {
            $errorMsg = "Poruka nije poslata. Greška: {$mail->ErrorInfo}";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
  <meta charset="UTF-8">
  <title>Global War Strategy - Kontakt</title>
  <link rel="stylesheet" href="gws.css">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon.png">
</head>
<body class="body">

<div class="topMenu">
  <a href="index.php" class="link">Početna</a>
  <a href="register.php" class="link">Registracija</a>
  <a href="login.php" class="link">Prijava</a>
</div>

<div class="mainWrapper">

  <div class="content">
    <h1>Kontaktirajte nas</h1>
    <p>Ako imate pitanja, predloge ili prijave grešaka, slobodno popunite formular ispod.</p>

    <?php if($successMsg): ?>
      <p style="color:lightgreen; font-weight:bold;"><?php echo $successMsg; ?></p>
    <?php elseif($errorMsg): ?>
      <p style="color:red; font-weight:bold;"><?php echo $errorMsg; ?></p>
    <?php endif; ?>

    <form action="" method="post">
      <label for="name">Ime:</label><br>
      <input type="text" id="name" name="name" class="textbox" required><br><br>

      <label for="email">Email:</label><br>
      <input type="email" id="email" name="email" class="textbox" required><br><br>

      <label for="discord">Discord (opciono):</label><br>
      <input type="text" id="discord" name="discord" class="textbox" placeholder="Paradoxer#8391"><br><br>

      <label for="message">Poruka:</label><br>
      <textarea id="message" name="message" rows="6" class="textbox" required></textarea><br><br>

      <input type="submit" value="Pošalji" class="button">
    </form>
  </div>

</div>

<div class="footer">
  <p>GWS by Cizmonex © 2025. Sva prava zadržana.</p>
</div>

</body>
</html>