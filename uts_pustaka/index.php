<?php

require_once 'functions.php';

$buku = query("SELECT * FROM buku");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin - Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="nav-container">
        <h1>Daftar Koleksi Buku</h1>
        <a href="login/index.php" class="logout-btn" onclick="return confirm('Apakah Anda yakin ingin logout?');">LOGOUT</a>
    </div>

    <div class="action-container">
        <a href="tambah.php" class="btn tambah">TAMBAH DATA BUKU</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Cover Buku</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th>Tahun Terbit</th>
                <th>Stok</th>
                <th>Harga</th>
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
                
                <!-- Menampilkan Kolom Stok -->
                <td><?= htmlspecialchars($row["stok"]); ?></td>
                
                <!-- Menampilkan Kolom Harga dengan Format Rupiah -->
                <td>Rp <?= number_format($row["harga"], 0, ',', '.'); ?></td>

                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn edit">Edit</a>
                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn hapus" onclick="return confirm('Yakin ingin menghapus buku ini?');">Hapus</a>
                </td>
            </tr>
            <?php $i++; ?>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>