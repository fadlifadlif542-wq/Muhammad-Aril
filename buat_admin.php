
<?php
require_once 'koneksi.php';

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "INSERT INTO admin "("username", password) VALUES (?, ?)
);

$stmt->execute([$username, $password]);

echo "Admin berhasil dibuat!";
?>
