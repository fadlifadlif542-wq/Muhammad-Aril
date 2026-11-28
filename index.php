
<?php

require_once 'koneksi.php';
require_once 'auth.php';

$judul = "Dashboard";

$totalKamar = $pdo->query(
    "SELECT COUNT(*) FROM kamar"
)->fetchColumn();

$totalTamu = $pdo->query(
    "SELECT COUNT(*) FROM tamu"
)->fetchColumn();

$totalPemesanan = $pdo->query(
    "SELECT COUNT(*) FROM pemesanan"
)->fetchColumn();

$totalPendapatan = $pdo->query(
    "SELECT COALESCE(SUM(total_harga),0)
     FROM pemesanan
     WHERE status IN ('Dikonfirmasi','Check-in','Selesai')"
)->fetchColumn();

require 'header.php';

?>

<div class="welcome">
    <h1>Selamat Datang di Arunika Hotel</h1>
    <p>Kelola pemesanan hotel dengan mudah.</p>
</div>

<div class="cards">

    <div class="card">
        <h3>Total Kamar</h3>
        <h1><?= $totalKamar ?></h1>
    </div>

    <div class="card">
        <h3>Total Tamu</h3>
        <h1><?= $totalTamu ?></h1>
    </div>

    <div class="card">
        <h3>Total Pemesanan</h3>
        <h1><?= $totalPemesanan ?></h1>
    </div>

    <div class="card">
        <h3>Total Pendapatan</h3>
        <h2><?= rupiah($totalPendapatan) ?></h2>
    </div>

</div>

<?php require 'footer.php'; ?>
