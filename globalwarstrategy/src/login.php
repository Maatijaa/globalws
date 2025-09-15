<?php
session_start();

$host = 'localhost';
$dbname = 'gws_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Konekcija nije uspela: " . $e->getMessage());
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        $message = "⚠️ Molimo popunite sva polja.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            if (isset($user['is_verified']) && !$user['is_verified']) {
                $message = "⚠️ Vaš nalog nije verifikovan. Proverite email.";
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header("Location: index.php");
                exit;
            }
        } else {
            $message = "❌ Pogrešno korisničko ime ili lozinka.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Prijava - Global War Strategy</title>
    <link rel="stylesheet" href="gws.css">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon.png">
</head>
<body class="body">

<div class="mainWrapper" style="justify-content:center; margin-top:50px;">
    <div class="content" style="max-width:400px; margin:auto; text-align:center;">
        <h1>Prijava</h1>

        <?php if ($message): ?>
            <div style="margin-bottom:15px; color:#ff6b6b; font-weight:bold;"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div style="margin-bottom:10px; text-align:left;">
                <label for="username">Korisničko ime</label>
                <input type="text" id="username" name="username" class="textbox" required>
            </div>

            <div style="margin-bottom:20px; text-align:left;">
                <label for="password">Lozinka</label>
                <input type="password" id="password" name="password" class="textbox" required>
            </div>

            <input type="submit" class="button" value="Prijavi se">
        </form>

        <p style="margin-top:15px;">Nemate nalog? <a href="register.php">Registrujte se ovde</a></p>
    </div>
</div>

<div class="footer">
  <p>GWS by Cizmonex © 2025. Sva prava zadržana.</p>
  <a href="contact.php" class="link">Kontakt</a>
</div>

</body>
</html>
