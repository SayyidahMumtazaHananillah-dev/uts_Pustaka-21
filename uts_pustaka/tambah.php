<?php

require_once 'functions.php';

if (isset($_POST["submit"])) {

    if (tambah($_POST) > 0) {
        // Jika data berhasil ditambahkan
        echo "
        <script>
            alert('Data buku berhasil ditambahkan!');
            document.location.href = 'index.php'; // kembali ke halaman utama
        </script>
        ";
    } else {
        // Jika data gagal ditambahkan
        echo "
        <script>
            alert('Data buku gagal ditambahkan!');
        </script>
        ";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Tambah Data Buku</h1>

    <form action="" method="post" enctype="multipart/form-data">
        <ul>
            <li>
                <label for="judul_buku">Judul Buku</label>
                <input type="text" name="judul_buku" id="judul_buku" placeholder="Masukkan judul buku..." required>
            </li>

            <li>
                <label for="pengarang">Nama Pengarang</label>
                <input type="text" name="pengarang" id="pengarang" placeholder="Masukkan nama pengarang..." required>
            </li>

            <li>
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="text" name="tahun_terbit" id="tahun_terbit" placeholder="Contoh: 2024" required>
            </li>
            
            <!-- Input Baru: Stok Buku -->
            <li>
                <label for="stok">Stok Buku</label>
                <input type="number" name="stok" id="stok" placeholder="Masukkan jumlah stok..." min="0" required>
            </li>

            <!-- Input Baru: Harga Buku -->
            <li>
                <label for="harga">Harga Buku</label>
                <input type="number" name="harga" id="harga" placeholder="Masukkan harga buku (Contoh: 50000)..." min="0" required>
            </li>
            
            <li>
                <label for="cover_buku">Cover Buku</label>
                <input type="file" name="cover_buku" id="cover_buku" required>
            </li>

            <li>
                <button type="submit" name="submit" class="btn tambah">
                    SIMPAN BUKU
                </button>
            </li>
        </ul>

        <div style="margin-top: 20px;">
            <a href="index.php" class="btn edit">KEMBALI</a>
        </div>
    </form>

</body>
</html>