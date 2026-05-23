<?php
// Memanggil file functions.php yang ada di luar folder login/register
require_once '../functions.php';

// ==================== CEK SUBMIT FORM REGISTER ====================
if (isset($_POST["register"])) {

    // Memanggil fungsi register() di functions.php untuk memproses data form
    if (register($_POST) > 0) {
        echo "
        <script>
            alert('Registrasi berhasil! Silakan login.');
            document.location.href = '../login/index.php'; // dialihkan ke halaman login
        </script>
        ";
    } else {
        // Jika gagal (atau return false karena username/email duplikat & password salah)
        echo "
        <script>
            alert('Registrasi gagal! Periksa kembali data Anda.');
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
    <title>Register - Perpustakaan</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <h1>Halaman Register</h1>

    <form action="" method="post">
        <ul>
            <li>
                <label for="NIS">Nomor NIS :</label>
                <input type="text" name="NIS" id="NIS" placeholder="Masukkan NIS..." required>
            </li>
            
            <li>
                <label for="NISN">Nomor NISN :</label>
                <input type="text" name="NISN" id="NISN" placeholder="Masukkan NISN..." required>
            </li>

            <li>
                <label for="nama_lengkap">Nama Lengkap :</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" placeholder="Masukkan nama lengkap..." required>
            </li>

            <li>
                <label for="kelas">Kelas :</label>
                <input type="text" name="kelas" id="kelas" placeholder="Contoh: XI PPLG 1" required>
            </li>

            <li>
                <label for="email">Email :</label>
                <input type="email" name="email" id="email" placeholder="contoh@email.com" required>
            </li>

            <li>
                <label for="username">Username :</label>
                <input type="text" name="username" id="username" placeholder="Buat username..." required>
            </li>

            <li>
                <label for="password">Password :</label>
                <input type="password" name="password" id="password" placeholder="Buat password..." required>
            </li>

            <li>
                <label for="password2">Konfirmasi Password :</label>
                <input type="password" name="password2" id="password2" placeholder="Ulangi password..." required>
            </li>

            <li>
                <button type="submit" name="register" class="btn tambah" style="width: 100%; margin-top: 10px;">
                    Register Account
                </button>
            </li>
        </ul>
    </form>

    <div style="text-align: center; margin-top: 15px;">
        <p>Sudah punya akun? <a href="../login/index.php" style="color: #3498db; font-weight: bold; text-decoration: none;">Login di sini</a></p>
    </div>

</body>
</html>