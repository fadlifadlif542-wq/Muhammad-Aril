
<?php

require_once 'koneksi.php';
require_once 'auth.php';

$judul = "Data Tamu";
$error = "";

// TAMBAH TAMU
if (isset($_POST['simpan'])) {

    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $telepon = trim($_POST['telepon']);
    $alamat = trim($_POST['alamat']);
    $id = (int)($_POST['id'] ?? 0);

    if ($nama != "") {

        if ($id > 0) {

            $stmt = $pdo->prepare(
                "UPDATE tamu SET nama=?, email=?,
                telepon=?, alamat=? WHERE id=?"
            );

            $stmt->execute([
                $nama, $email, $telepon, $alamat, $id
            ]);

        } else {

            $stmt = $pdo->prepare(
                "INSERT INTO tamu
                (nama, email, telepon, alamat)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $nama, $email, $telepon, $alamat
            ]);

        }

        header("Location: tamu.php");
        exit;

    } else {
        $error = "Nama tamu wajib diisi.";
    }
}

// HAPUS TAMU
if (isset($_GET['hapus'])) {

    try {

        $stmt = $pdo->prepare(
            "DELETE FROM tamu WHERE id=?"
        );

        $stmt->execute([(int)$_GET['hapus']]);

        header("Location: tamu.php");
        exit;

    } catch (PDOException $e) {
        $error = "Tamu memiliki riwayat pemesanan.";
    }
}

// EDIT TAMU
$edit = null;

if (isset($_GET['edit'])) {

    $stmt = $pdo->prepare(
        "SELECT * FROM tamu WHERE id=?"
    );

    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

// DATA TAMU
$data = $pdo->query(
    "SELECT * FROM tamu ORDER BY id DESC"
)->fetchAll();

require 'header.php';

?>

<div class="box">

    <h3><?= $edit ? 'Edit Data Tamu' : 'Tambah Tamu' ?></h3>

    <?php if ($error): ?>
        <p class="error"><?= aman($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="id"
               value="<?= (int)($edit['id'] ?? 0) ?>">

        <label>Nama Lengkap</label>
        <input type="text" name="nama"
               value="<?= aman($edit['nama'] ?? '') ?>"
               required>

        <label>Email</label>
        <input type="email" name="email"
               value="<?= aman($edit['email'] ?? '') ?>">

        <label>Nomor Telepon</label>
        <input type="text" name="telepon"
               value="<?= aman($edit['telepon'] ?? '') ?>">

        <label>Alamat</label>
        <textarea name="alamat"><?= aman($edit['alamat'] ?? '') ?></textarea>

        <button type="submit" name="simpan">
            <?= $edit ? 'Update Tamu' : 'Simpan Tamu' ?>
        </button>

        <?php if ($edit): ?>
            <a href="tamu.php">Batal</a>
        <?php endif; ?>

    </form>

</div>

<div class="box">

    <h3>Daftar Tamu</h3>

    <table>

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($data as $i => $t): ?>

        <tr>
            <td><?= $i+1 ?></td>
            <td><?= aman($t['nama']) ?></td>
            <td><?= aman($t['email']) ?></td>
            <td><?= aman($t['telepon']) ?></td>
            <td><?= aman($t['alamat']) ?></td>

            <td>
                <a href="tamu.php?edit=<?= $t['id'] ?>">Edit</a>

                <a href="tamu.php?hapus=<?= $t['id'] ?>"
                   onclick="return confirm('Hapus data tamu?')">
                   Hapus
                </a>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>

</div>

<?php require 'footer.php'; ?>
