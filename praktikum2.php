<?php
session_start();

// 1. LOGIKA LOGOUT
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

// 2. LOGIKA LOGIN
if (isset($_POST['login'])) {
    $_SESSION['user'] = $_POST['username'];
    $_SESSION['data_list'] = []; // Inisialisasi tempat simpan data (Database simulasi)
}

// 3. LOGIKA CREATE (Tambah Data)
if (isset($_POST['tambah']) && !empty($_POST['item'])) {
    $_SESSION['data_list'][] = htmlspecialchars($_POST['item']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tugas Praktikum Minimalis</title>
</head>
<body>

    <?php if (!isset($_SESSION['user'])): ?>
        <h2>Login Sistem</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Masukkan Nama" required>
            <button type="submit" name="login">Masuk</button>
        </form>

    <?php else: ?>
        <h2>Selamat Datang, <?php echo $_SESSION['user']; ?>!</h2>
        <a href="?logout=1">Logout</a>
        <hr>

        <h3>Tambah Data (Create)</h3>
        <form method="POST">
            <input type="text" name="item" placeholder="Ketik sesuatu..." required>
            <button type="submit" name="tambah">Simpan</button>
        </form>

        <h3>Daftar Data (Read)</h3>
        <ul>
            <?php if (empty($_SESSION['data_list'])): ?>
                <li>Belum ada data.</li>
            <?php else: ?>
                <?php foreach ($_SESSION['data_list'] as $data): ?>
                    <li><?php echo $data; ?></li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    <?php endif; ?>

</body>
</html>