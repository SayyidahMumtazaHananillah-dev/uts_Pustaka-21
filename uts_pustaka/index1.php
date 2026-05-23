<?php
// session_start();
// if(!isset($_SESSION["login"])){
//     header("Location: login/index.php");
//     exit;
// }

require_once 'functions.php';

// Mengambil data dari tabel buku
$buku = query("SELECT * FROM buku");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Koleksi Buku - Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="nav-container">
        <h1>Daftar Koleksi Buku</h1>
        <a href="login/index.php" class="logout-btn" onclick="return confirm('Apakah Anda yakin ingin logout?');">LOGOUT</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Cover Buku</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th>Tahun Terbit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; ?>
            <?php foreach ($buku as $row) : ?>
            <tr>
                <td><?= $i; ?></td>

                <td>
                    <?php if (!empty($row["cover_buku"])): ?>
                        <img src="img/<?= $row["cover_buku"]; ?>" width="80" alt="Cover Buku">
                    <?php else: ?>
                        <em>Tidak ada cover</em>
                    <?php endif; ?>
                </td>

                <td class="text-left"><strong><?= htmlspecialchars($row["judul_buku"]); ?></strong></td>
                <td><?= htmlspecialchars($row["pengarang"]); ?></td>
                <td><?= htmlspecialchars($row["tahun_terbit"]); ?></td>

                <td>
                    <a href="index2.php?id=<?= $row['id']; ?>" class="btn pinjam">Pinjam Buku</a>
                </td>
            </tr>
            <?php $i++; ?>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>