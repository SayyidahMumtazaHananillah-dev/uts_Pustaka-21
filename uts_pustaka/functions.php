<?php

// Sesuaikan nama database kamu di sini (contoh: perpustakaan)
$conn = mysqli_connect("localhost", "root", "", "pustaka_21");

// ==================== FUNGSI QUERY ====================
function query($query){
    global $conn; 

    $result = mysqli_query($conn, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }

    return $rows;
}

// ==================== FUNGSI UPLOAD COVER BUKU ====================
function upload(){
    // Mengambil informasi file dari form (ganti input file di HTML menjadi name="cover_buku")
    $namaFile   = $_FILES['cover_buku']['name'];    
    $ukuranFile = $_FILES['cover_buku']['size'];    
    $error      = $_FILES['cover_buku']['error'];    
    $tmpName    = $_FILES['cover_buku']['tmp_name']; 

    if ($error === 4) {
        echo "<script>alert('Pilih cover buku terlebih dahulu!');</script>";
        return false;
    }

    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if (!in_array($ekstensiGambar, $ekstensiValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }

    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar!');</script>";
        return false;
    }

    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

    // Memindahkan file ke folder img/
    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}

// ==================== FUNGSI TAMBAH BUKU (UPDATED) ====================
function tambah($data){
    global $conn;

    $judul_buku  = htmlspecialchars($data["judul_buku"]);
    $pengarang   = htmlspecialchars($data["pengarang"]);
    $tahun_terbit = htmlspecialchars($data["tahun_terbit"]);
    
    // Menangkap data baru: stok dan harga
    $stok        = htmlspecialchars($data["stok"]);
    $harga       = htmlspecialchars($data["harga"]);

    // Memanggil fungsi upload gambar
    $cover_buku = upload();

    if (!$cover_buku) {
        return false;
    }

    // Query INSERT data ke tabel buku (sudah ditambah kolom stok dan harga)
    $query = "INSERT INTO buku (judul_buku, pengarang, tahun_terbit, cover_buku, stok, harga) VALUES
              ('$judul_buku', '$pengarang', '$tahun_terbit', '$cover_buku', '$stok', '$harga')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// ==================== FUNGSI HAPUS BUKU ====================
function hapus($id){
    global $conn;

    // Mengambil data buku untuk mengetahui nama file cover
    $buku = query("SELECT * FROM buku WHERE id = $id")[0];

    if ($buku['cover_buku'] != "" && file_exists("img/" . $buku['cover_buku'])) {
        unlink("img/" . $buku['cover_buku']);
    }

    mysqli_query($conn, "DELETE FROM buku WHERE id = $id");

    return mysqli_affected_rows($conn);
}

// ==================== FUNGSI UBAH BUKU (UPDATED) ====================
function ubah($data){
    global $conn;

    $id           = $data["id"];
    $judul_buku   = htmlspecialchars($data["judul_buku"]);
    $pengarang    = htmlspecialchars($data["pengarang"]);
    $tahun_terbit = htmlspecialchars($data["tahun_terbit"]);
    
    // Menangkap data baru: stok dan harga
    $stok         = htmlspecialchars($data["stok"]);
    $harga        = htmlspecialchars($data["harga"]);
    
    $coverLama    = htmlspecialchars($data["coverLama"]);

    if ($_FILES['cover_buku']['error'] === 4) {
        $cover_buku = $coverLama;
    } else {
        $cover_buku = upload();
        if (!$cover_buku) {
            return false;
        }

        if ($coverLama != "" && file_exists("img/" . $coverLama)) {
            unlink("img/" . $coverLama);
        }
    }

    // Query UPDATE data tabel buku (sudah ditambah kolom stok dan harga)
    $query = "UPDATE buku SET
                judul_buku = '$judul_buku',
                pengarang = '$pengarang',
                tahun_terbit = '$tahun_terbit',
                cover_buku = '$cover_buku',
                stok = '$stok',
                harga = '$harga'
              WHERE id = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// ==================== FUNGSI REGISTER USER ====================
function register($data){
    global $conn;

    $NIS          = htmlspecialchars($data["NIS"]);
    $NISN         = htmlspecialchars($data["NISN"]);
    $nama_lengkap = htmlspecialchars($data["nama_lengkap"]);
    $kelas        = htmlspecialchars($data["kelas"]);
    $email        = htmlspecialchars($data["email"]);
    $password     = mysqli_real_escape_string($conn, $data["password"]);
    $password2    = mysqli_real_escape_string($conn, $data["password2"]);

    // Cek apakah NIS atau Email sudah terdaftar
    $result = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email' OR NIS = '$NIS'");

    if (mysqli_fetch_assoc($result)) {
        echo "<script>alert('NIS atau Email sudah terdaftar!');</script>";
        return false;
    }

    if ($password !== $password2) {
        echo "<script>alert('Konfirmasi password tidak sesuai!');</script>";
        return false;
    }

    // Hash password demi keamanan
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insert ke tabel users sesuai struktur gambar 1
    $query = "INSERT INTO users (NIS, NISN, nama_lengkap, kelas, email, password, password2, role) 
              VALUES ('$NIS', '$NISN', '$nama_lengkap', '$kelas', '$email', '$password_hashed', '$password2', 'user')";
    
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// ==================== FUNGSI TAMBAH PEMINJAMAN ====================
function tambahPeminjaman($data){
    global $conn;

    $NIS            = htmlspecialchars($data["NIS"]);
    $nama_peminjam  = htmlspecialchars($data["nama_peminjam"]);
    $kelas          = htmlspecialchars($data["kelas"]);
    $judul_buku     = htmlspecialchars($data["judul_buku"]);
    $tanggal_pinjam = htmlspecialchars($data["tanggal_pinjam"]);
    $tanggal_kembali= htmlspecialchars($data["tanggal_kembali"]);

    $query = "INSERT INTO peminjaman (NIS, nama_peminjam, kelas, judul_buku, tanggal_pinjam, tanggal_kembali) 
              VALUES ('$NIS', '$nama_peminjam', '$kelas', '$judul_buku', '$tanggal_pinjam', '$tanggal_kembali')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

?>