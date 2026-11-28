
<?php
session_start();
require_once 'koneksi.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['admin']);
    $password = $_POST['admin123'];

    $stmt = $pdo->prepare(
        "SELECT * FROM admin WHERE username = ?"
    );

    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {

        session_regenerate_id(true);

        $_SESSION['admin'] = $admin['username'];
        $_SESSION['admin_id'] = $admin['id'];

        header("Location: index.php");
        exit;

    } else {

        $error = "Username atau password salah!";

    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">

<div class="login-box">

    <h1>ARUNIKA HOTEL</h1>
    <p>Silakan login ke akun admin</p>

    <?php if ($error): ?>
        <div class="error">
            <?= aman($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">LOGIN</button>

    </form>

</div>

</body>
</html>
