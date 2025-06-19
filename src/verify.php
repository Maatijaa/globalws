<?php
$token = $_GET['token'] ?? '';
if (!$token) {
    echo "Nevažeći link.";
    exit();
}

$host = 'localhost';
$db = 'gws_db';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

$stmt = $conn->prepare("UPDATE users SET is_verified = 1, verification_token = NULL WHERE verification_token = ?");
$stmt->bind_param("s", $token);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "✅ Nalog je uspešno aktiviran! Možete se sada prijaviti.";
} else {
    echo "❌ Token nije validan ili je nalog već aktiviran.";
}

$stmt->close();
$conn->close();
?>