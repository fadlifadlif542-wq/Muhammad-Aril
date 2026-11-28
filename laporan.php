
<?php

require_once 'koneksi.php';
require_once 'auth.php';

$judul = "Laporan Pemesanan";

$awal = $_GET['awal'] ?? date('Y-m-01');
$akhir = $_GET['akhir'] ?? date('Y-m-d');

$stmt = $pdo->prepare(
    "SELECT p.*, t.nama, k.nomor_kamar
     FROM pemesanan p
     JOIN tamu t ON p.tamu_id=t.id
     JOIN kamar k ON p.kamar_id=k.id
     WHERE p.tanggal_pesan >= ?
     AND p.tanggal_pesan < ?
     ORDER BY p.tanggal_pesan DESC"
);

$stmt->execute([
    $awal . " 00:00:00",
    date('Y-m-d', strtotime($akhir . ' +1 day')) . " 00:00:00"
]);

$data = $stmt->fetchAll();

$total = 0;

foreach ($data as $p) {

    if ($p['status'] != 'Dibatalkan') {
        $total += $p['total_harga'];
    }

}

require 'header.php';

?>

<div class="box">

    <h3>Filter Laporan</h3>

    <form method="GET">

        <label>Tanggal Awal</label>
        <input type="date" name="awal"
               value="<?= aman($awal) ?>" required>

        <label>Tanggal Akhir</label>
        <input type="date" name="akhir"
               value="<?= aman($akhir) ?>" required>

        <button type="submit">Tampilkan</button>

    </form>

</div>

<div class="box">

    <h3>Hasil Laporan</h3>

    <h2>Total: <?= rupiah($total) ?></h2>

    <button onclick="window.print()">
        Cetak Laporan
    </button>

    <table>

        <tr>
            <th>No</th>
            <th>Kode Booking</th>
            <th>Nama Tamu</th>
            <th>Kamar</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Total</th>
            <th>Status</th>
        </tr>

        <?php foreach ($data as $i => $p): ?>

        <tr>

            <td><?= $i+1 ?></td>

            <td><?= aman($p['kode_booking']) ?></td>

            <td><?= aman($p['nama']) ?></td>

            <td><?= aman($p['nomor_kamar']) ?></td>

            <td><?= aman($p['check_in']) ?></td>

            <td><?= aman($p['check_out']) ?></td>

            <td><?= rupiah($p['total_harga']) ?></td>

            <td><?= aman($p['status']) ?></td>

        </tr>

        <?php endforeach; ?>

    </table>

</div>

<?php require 'footer.php'; ?>
