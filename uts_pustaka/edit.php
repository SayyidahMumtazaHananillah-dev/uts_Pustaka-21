<?php
// Memanggil file functions.php
require_once 'functions.php';

// Mengambil id dari URL (contoh: edit.php?id=3)
$id = $_GET["id"];

// Mengambil data buku berdasarkan id sesuai struktur baru
// [0] karena hasil query berupa array multidimensi
$buku = query("SELECT * FROM buku WHERE id = $id")[0];

// Mengecek apakah tombol submit ditekan
if (isset($_POST["submit"])) {

    // Memanggil fungsi ubah() untuk mengubah data buku di database
    if (ubah($_POST) > 0) {
        echo "
        <script>
            alert('Data buku berhasil diubah!');
            document.location.href = 'index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data buku gagal atau tidak ada yang diubah!');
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
    <title>Edit Data Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Edit Data Buku</h1>

    <form action="" method="post" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $buku['id']; ?>">

        <input type="hidden" name="coverLama" value="<?= $buku['cover_buku']; ?>">

        <ul>
            <li>
                <label for="judul_buku">Judul Buku</label>
                <input type="text" name="judul_buku" id="judul_buku" 
                       value="<?= htmlspecialchars($buku['judul_buku']); ?>" required>
            </li>

            <li>
                <label for="pengarang">Nama Pengarang</label>
                <input type="text" name="pengarang" id="pengarang" 
                       value="<?= htmlspecialchars($buku['pengarang']); ?>" required>
            </li>

            <li>
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="text" name="tahun_terbit" id="tahun_terbit" 
                       value="<?= htmlspecialchars($buku['tahun_terbit']); ?>" required>
            </li>

            <!-- Input Edit Baru: Stok Buku -->
            <li>
                <label for="stok">Stok Buku</label>
                <input type="number" name="stok" id="stok" min="0"
                       value="<?= htmlspecialchars($buku['stok']); ?>" required>
            </li>

            <!-- Input Edit Baru: Harga Buku -->
            <li>
                <label for="harga">Harga Buku</label>
                <input type="number" name="harga" id="harga" min="0"
                       value="<?= htmlspecialchars($buku['harga']); ?>" required>
            </li>

            <li>
                <label for="cover_buku">Cover Buku</label><br>

                <?php if (!empty($buku['cover_buku'])): ?>
                    <img src="img/<?= $buku['cover_buku']; ?>" width="100" style="margin: 10px 0; border-radius: 4px;"><br>
                <?php endif; ?>

                <input type="file" name="cover_buku" id="cover_buku">
                <small style="display: block; color: #7f8c8d; margin-top: 5px;">
                    *Kosongkan jika tidak ingin mengganti cover buku
                </small>
            </li>

            <li>
                <button type="submit" name="submit" class="btn tambah">
                    SIMPAN PERUBAHAN
                </button>
            </li>
        </ul>

        <div style="margin-top: 20px;">
            <a href="index.php" class="btn edit">BATAL</a>
        </div>
    </form>

</body>
</html>