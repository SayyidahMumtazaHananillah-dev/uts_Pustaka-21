<?php
// session_start();
// if(!isset($_SESSION["login"])){
//     header("Location: login/index.php");
//     exit;
// }

require_once 'functions.php';

// Mengambil id buku dari URL parameter (?id=...)
if (isset($_GET["id"])) {
    $id_buku = $_GET["id"];
    // Ambil data buku yang dipilih untuk mengisi otomatis field judul_buku di form
    $buku_pilihan = query("SELECT * FROM buku WHERE id = $id_buku");
    
    if (!empty($buku_pilihan)) {
        $judul_buku_otomatis = $buku_pilihan[0]['judul_buku'];
    } else {
        $judul_buku_otomatis = "";
    }
} else {
    $judul_buku_otomatis = "";
}

// ==================== CEK SUBMIT FORM PEMINJAMAN ====================
if (isset($_POST["submit"])) {
    
    // Memanggil fungsi tambahPeminjaman() yang ada di functions.php
    if (tambahPeminjaman($_POST) > 0) {
        echo "
        <script>
            alert('Buku berhasil dipinjam! Data telah dicatat.');
            document.location.href = 'index.php'; // Kembali ke daftar koleksi buku
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Gagal memproses peminjaman buku.');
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
    <title>Form Peminjaman Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="nav-container">
        <h1>Form Transaksi Peminjaman</h1>
        <a href="login/index.php" class="logout-btn" onclick="return confirm('Apakah Anda yakin ingin logout?');">LOGOUT</a>
    </div>

    <form action="" method="post">
        <ul>
            <li>
                <label for="NIS">NIS Siswa</label>
                <input type="number" name="NIS" id="NIS" placeholder="Masukkan NIS Siswa..." required>
            </li>

            <li>
                <label for="nama_peminjam">Nama Lengkap Peminjam</label>
                <input type="text" name="nama_peminjam" id="nama_peminjam" placeholder="Masukkan nama peminjam..." required>
            </li>

            <li>
                <label for="kelas">Kelas</label>
                <input type="text" name="kelas" id="kelas" placeholder="Contoh: XI RPL 1" required>
            </li>

            <li>
                <label for="judul_buku">Judul Buku</label>
                <input type="text" name="judul_buku" id="judul_buku" value="<?= htmlspecialchars($judul_buku_otomatis); ?>" required>
            </li>

            <li>
                <label for="tanggal_pinjam">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="<?= date('Y-m-d'); ?>" required>
                </li>

            <li>
                <label for="tanggal_kembali">Tanggal Harus Kembali</label>
                <input type="date" name="tanggal_kembali" id="tanggal_kembali" required>
            </li>

            <li>
                <button type="submit" name="submit" class="btn tambah">
                    PROSES PINJAM
                </button>
            </li>
        </ul>

        <div style="margin-top: 20px;">
            <a href="index.php" class="btn edit">BATAL</a>
        </div>
    </form>

</body>
</html>