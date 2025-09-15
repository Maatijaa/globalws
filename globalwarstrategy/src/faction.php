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

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Provera da li je već izabrao frakciju
$stmt = $pdo->prepare("SELECT faction FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$currentFaction = $stmt->fetchColumn();

if ($currentFaction) {
    header("Location: index.php");
    exit;
}

// Ako korisnik pošalje izbor
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $faction = $_POST['faction'] ?? '';
    if (in_array($faction, ['usa', 'russia'])) {
        $update = $pdo->prepare("UPDATE users SET faction = ? WHERE id = ?");
        $update->execute([$faction, $user_id]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Izbor Frakcije - Global War Strategy</title>
    <link rel="stylesheet" href="gws.css">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon.png">
</head>
<body class="body">

<div class="mainWrapper" style="justify-content:center; margin-top:50px;">
    <div class="content" style="max-width:700px; margin:auto; text-align:center;">
        <h1>Izaberite svoju frakciju</h1>

        <form method="POST" action="faction.php">
            <div class="faction-container">
                
                <label>
                    <input type="radio" name="faction" value="usa" required>
                    <div class="faction-card">
                        <img src="assets/images/silaamerika.png" alt="Amerika">
                        <h3>🇺🇸 Amerika</h3>
                    </div>
                </label>

                <label>
                    <input type="radio" name="faction" value="russia" required>
                    <div class="faction-card">
                        <img src="assets/images/silarusija.png" alt="Rusija">
                        <h3>🇷🇺 Rusija</h3>
                    </div>
                </label>

            </div>

            <button type="submit" class="confirm-btn">Potvrdi izbor</button>
        </form>
    </div>
</div>

<div class="footer">
  <p>GWS by Cizmonex © 2025. Sva prava zadržana.</p>
  <a href="contact.php" class="link">Kontakt</a>
</div>

</body>
</html>