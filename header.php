
<?php
if (!isset($judul)) {
    $judul = "Dashboard";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= aman($judul) ?> | Arunika Hotel</title>

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="container">

    <aside class="sidebar">

        <h2>ARUNIKA</h2>
        <p>HOTEL MANAGEMENT</p>

        <nav>
            <a href="index.php">Dashboard</a>
            <a href="kamar.php">Data Kamar</a>
            <a href="tamu.php">Data Tamu</a>
            <a href="pemesanan.php">Pemesanan</a>
            <a href="laporan.php">Laporan</a>
            <a href="logout.php">Logout</a>
        </nav>

    </aside>

    <main class="content">

        <header class="topbar">
            <h2><?= aman($judul) ?></h2>

            <span>
                Admin: <?= aman($_SESSION['admin']) ?>
            </span>
        </header>
