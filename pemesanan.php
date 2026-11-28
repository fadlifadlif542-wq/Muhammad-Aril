
<?php

require_once 'koneksi.php';
require_once 'auth.php';

$judul = "Pemesanan";
$error = "";

if (isset($_POST['simpan'])) {

    $tamu = (int)$_POST['tamu_id'];
    $kamar = (int)$_POST['kamar_id'];
    $checkin = $_POST['check_in'];
    $checkout = $_POST['check_out'];
    $jumlah = (int)$_POST['jumlah_tamu'];

    if (
        $tamu > 0 &&
        $kamar > 0 &&
        $checkin &&
        $checkout &&
        $checkout > $checkin &&
        $jumlah > 0
    ) {

        try {

            $pdo->beginTransaction();

            // CEK KAMAR
            $stmt = $pdo->prepare(
                "SELECT * FROM kamar
                 WHERE id=? AND status='Tersedia'
                 FOR UPDATE"
            );

            $stmt->execute([$kamar]);
            $dataKamar = $stmt->fetch();

            if (!$dataKamar) {
                throw new Exception("Kamar tidak tersedia.");
            }

            // CEK KAPASITAS
            if ($jumlah > $dataKamar['kapasitas']) {
                throw new Exception("Jumlah tamu melebihi kapasitas kamar.");
            }

            // CEK JADWAL PEMESANAN
            $stmt = $pdo->prepare(
                "SELECT COUNT(*) FROM pemesanan
                 WHERE kamar_id=?
                 AND status NOT IN ('Dibatalkan','Selesai')
                 AND check_in < ?
                 AND check_out > ?"
            );

            $stmt->execute([
                $kamar,
                $checkout,
                $checkin
            ]);

            if ($stmt->fetchColumn() > 0) {
                throw new Exception(
                    "Kamar sudah dipesan pada tanggal tersebut."
                );
            }

            // HITUNG MALAM
            $tanggal1 = new DateTime($checkin);
            $tanggal2 = new DateTime($checkout);

            $malam = $tanggal1->diff($tanggal2)->days;

            $total = $malam * $dataKamar['harga'];

            // KODE BOOKING
            $kode = "BK" . date("ymd") . strtoupper(
                bin2hex(random_bytes(3))
            );

            // SIMPAN PEMESANAN
            $stmt = $pdo->prepare(
                "INSERT INTO pemesanan
                (kode_booking, tamu_id, kamar_id,
                check_in, check_out, jumlah_tamu,
                total_harga)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $kode,
                $tamu,
                $kamar,
                $checkin,
                $checkout,
                $jumlah,
                $total
            ]);

            $pdo->commit();

            header("Location: pemesanan.php");
            exit;

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = $e->getMessage();

        }

    } else {

        $error = "Periksa kembali tanggal dan data pemesanan.";

    }
}

// UPDATE STATUS
if (isset($_POST['update_status'])) {

    $id = (int)$_POST['id'];
    $status = $_POST['status'];

    $daftarStatus = [
        'Menunggu',
        'Dikonfirmasi',
        'Check-in',
        'Selesai',
        'Dibatalkan'
    ];

    if (in_array($status, $daftarStatus, true)) {

        $stmt = $pdo->prepare(
            "UPDATE pemesanan SET status=? WHERE id=?"
        );

        $stmt->execute([$status, $id]);

    }

    header("Location: pemesanan.php");
    exit;
}

// DATA TAMU DAN KAMAR
$tamu = $pdo->query(
    "SELECT * FROM tamu ORDER BY nama"
)->fetchAll();

$kamar = $pdo->query(
    "SELECT * FROM kamar WHERE status='Tersedia'
     ORDER BY nomor_kamar"
)->fetchAll();

// DATA PEMESANAN
$data = $pdo->query(
    "SELECT p.*, t.nama, k.nomor_kamar,
    k.tipe_kamar
    FROM pemesanan p
    JOIN tamu t ON p.tamu_id=t.id
    JOIN kamar k ON p.kamar_id=k.id
    ORDER BY p.id DESC"
)->fetchAll();

require 'header.php';

?>

<div class="box">

    <h3>Tambah Pemesanan</h3>

    <?php if ($error): ?>
        <p class="error"><?= aman($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Tamu</label>

        <select name="tamu_id" required>
            <option value="">Pilih Tamu</option>

            <?php foreach ($tamu as $t): ?>

                <option value="<?= $t['id'] ?>">
                    <?= aman($t['nama']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label>Pilih Kamar</label>

        <select name="kamar_id" required>
            <option value="">Pilih Kamar</option>

            <?php foreach ($kamar as $k): ?>

                <option value="<?= $k['id'] ?>">
                    <?= aman($k['nomor_kamar']) ?>
                    - <?= aman($k['tipe_kamar']) ?>
                    - <?= rupiah($k['harga']) ?>/malam
                </option>

            <?php endforeach; ?>

        </select>

        <label>Check-in</label>
        <input type="date" name="check_in" required>

        <label>Check-out</label>
        <input type="date" name="check_out" required>

        <label>Jumlah Tamu</label>
        <input type="number" name="jumlah_tamu"
               min="1" value="1" required>

        <button type="submit" name="simpan">
            Simpan Pemesanan
        </button>

    </form>

</div>

<div class="box">

    <h3>Daftar Pemesanan</h3>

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
            <th>Update</th>
        </tr>

        <?php foreach ($data as $i => $p): ?>

        <tr>

            <td><?= $i+1 ?></td>

            <td><?= aman($p['kode_booking']) ?></td>

            <td><?= aman($p['nama']) ?></td>

            <td>
                <?= aman($p['nomor_kamar']) ?>
                (<?= aman($p['tipe_kamar']) ?>)
            </td>

            <td><?= aman($p['check_in']) ?></td>

            <td><?= aman($p['check_out']) ?></td>

            <td><?= rupiah($p['total_harga']) ?></td>

            <td><?= aman($p['status']) ?></td>

            <td>

                <form method="POST">

                    <input type="hidden" name="id"
                           value="<?= $p['id'] ?>">

                    <select name="status">

                        <?php
                        foreach ([
                            'Menunggu',
                            'Dikonfirmasi',
                            'Check-in',
                            'Selesai',
                            'Dibatalkan'
                        ] as $s):
                        ?>

                            <option value="<?= aman($s) ?>"
                                <?= $p['status'] == $s ? 'selected' : '' ?>>
                                <?= aman($s) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <button type="submit" name="update_status">
                        Update
                    </button>

                </form>

            </td>

        </tr>

        <?php endforeach; ?>

    </table>

</div>

<?php require 'footer.php'; ?>
