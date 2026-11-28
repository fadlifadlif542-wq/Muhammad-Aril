
<?php

$host = "localhost";
$dbname = "db_hotel";
$username = "root";
$password = "";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    die("Koneksi database gagal: " . $e->getMessage());

}

function aman($data) {
    return htmlspecialchars(
        (string)$data,
        ENT_QUOTES,
        'UTF-8'
    );
}

function rupiah($angka) {
    return "Rp " . number_format(
        $angka,
        0,
        ',',
        '.'
    );
}

?>
