
<?php
if (!defined('NAMA_APLIKASI')) {
    define('NAMA_APLIKASI', 'Perpustakaan Mini');
}

$jumlahTampil = count($buku ?? []);
$jumlahTotal = $ringkas["judul"] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judulHalaman) ?> - <?= NAMA_APLIKASI ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="navbar">
        <a class="brand" href="index.php">
            <?= NAMA_APLIKASI ?>
        </a>

        <nav class="menu">
            <a href="index.php">Katalog</a>
            <a href="tambah.php">Tambah Buku</a>

            <span class="akun">
                <?= htmlspecialchars($_SESSION["nama"] ?? "") ?>
                &middot;
                <a href="logout.php">Keluar</a>
            </span>
        </nav>
    </header>

    <div class="info-hasil">
        <p class="ringkas">
            Menampilkan <strong><?= $jumlahTampil ?></strong> dari
            <strong><?= $jumlahTotal ?></strong> judul.
        </p>
    </div>

    <div class="halaman">
