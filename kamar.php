
<?php

require_once 'koneksi.php';
require_once 'auth.php';

$judul = "Data Kamar";
$error = "";

// TAMBAH DAN EDIT KAMAR
if (isset($_POST['simpan'])) {

    $id = (int)($_POST['id'] ?? 0);

    $nomor = trim($_POST['nomor_kamar']);
    $tipe = trim($_POST['tipe_kamar']);
    $harga = (float)$_POST['harga'];
    $kapasitas = (int)$_POST['kapasitas'];
    $fasilitas = trim($_POST['fasilitas']);
    $status = $_POST['status'];

    if ($nomor && $tipe && $harga >= 0 && $kapasitas > 0 &&
        in_array($status, ['Tersedia', 'Perbaikan'])) {

        try {

            if ($id > 0) {

                $stmt = $pdo->prepare(
                    "UPDATE kamar SET
                    nomor_kamar=?,
                    tipe_kamar=?,
                    harga=?,
                    kapasitas=?,
                    fasilitas=?,
                    status=?
                    WHERE id=?"
                );

                $stmt->execute([
                    $nomor, $tipe, $harga,
                    $kapasitas, $fasilitas, $status, $id
                ]);

            } else {

                $stmt = $pdo->prepare(
                    "INSERT INTO kamar
                    (nomor_kamar, tipe_kamar, harga,
                    kapasitas, fasilitas, status)
                    VALUES (?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $nomor, $tipe, $harga,
                    $kapasitas, $fasilitas, $status
                ]);

            }

            header("Location: kamar.php");
            exit;

        } catch (PDOException $e) {
            $error = "Nomor kamar sudah digunakan.";
        }

    } else {
        $error = "Periksa kembali data kamar.";
    }
}

// HAPUS KAMAR
if (isset($_GET['hapus'])) {

    $id = (int)$_GET['hapus'];

    try {
        $stmt = $pdo->prepare(
            "DELETE FROM kamar WHERE id=?"
        );

        $stmt->execute([$id]);

        header("Location: kamar.php");
        exit;

    } catch (PDOException $e) {
        $error = "Kamar memiliki riwayat pemesanan.";
    }
}

// DATA EDIT
$edit = null;

if (isset($_GET['edit'])) {

    $stmt = $pdo->prepare(
        "SELECT * FROM kamar WHERE id=?"
    );

    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

// TAMPIL DATA
$data = $pdo->query(
    "SELECT * FROM kamar ORDER BY nomor_kamar ASC"
)->fetchAll();

require 'header.php';

?>

<div class="box">

    <h3><?= $edit ? 'Edit Kamar' : 'Tambah Kamar' ?></h3>

    <?php if ($error): ?>
        <p class="error"><?= aman($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="id"
               value="<?= (int)($edit['id'] ?? 0) ?>">

        <label>Nomor Kamar</label>
        <input type="text" name="nomor_kamar"
               value="<?= aman($edit['nomor_kamar'] ?? '') ?>"
               required>

        <label>Tipe Kamar</label>
        <input type="text" name="tipe_kamar"
               value="<?= aman($edit['tipe_kamar'] ?? '') ?>"
               required>

        <label>Harga Per Malam</label>
        <input type="number" name="harga" min="0"
               value="<?= aman($edit['harga'] ?? '') ?>"
               required>

        <label>Kapasitas</label>
        <input type="number" name="kapasitas" min="1"
               value="<?= aman($edit['kapasitas'] ?? 2) ?>"
               required>

        <label>Fasilitas</label>
        <input type="text" name="fasilitas"
               value="<?= aman($edit['fasilitas'] ?? '') ?>">

        <label>Status</label>
        <select name="status">
            <option value="Tersedia"
                <?= ($edit['status'] ?? '') === 'Tersedia' ? 'selected' : '' ?>>
                Tersedia
            </option>

            <option value="Perbaikan"
                <?= ($edit['status'] ?? '') === 'Perbaikan' ? 'selected' : '' ?>>
                Perbaikan
            </option>
        </select>

        <button type="submit" name="simpan">
            <?= $edit ? 'Update Kamar' : 'Simpan Kamar' ?>
        </button>

        <?php if ($edit): ?>
            <a href="kamar.php">Batal</a>
        <?php endif; ?>

    </form>

</div>

<div class="box">

    <h3>Daftar Kamar Hotel</h3>

    <table>

        <tr>
            <th>No</th>
            <th>Nomor</th>
            <th>Tipe</th>
            <th>Harga</th>
            <th>Kapasitas</th>
            <th>Fasilitas</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($data as $i => $k): ?>

        <tr>
            <td><?= $i+1 ?></td>
            <td><?= aman($k['nomor_kamar']) ?></td>
            <td><?= aman($k['tipe_kamar']) ?></td>
            <td><?= rupiah($k['harga']) ?></td>
            <td><?= (int)$k['kapasitas'] ?></td>
            <td><?= aman($k['fasilitas']) ?></td>
            <td><?= aman($k['status']) ?></td>

            <td>
                <a href="kamar.php?edit=<?= $k['id'] ?>">Edit</a>

                <a href="kamar.php?hapus=<?= $k['id'] ?>"
                   onclick="return confirm('Hapus kamar ini?')">
                   Hapus
                </a>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>

</div>

<?php require 'footer.php'; ?>
