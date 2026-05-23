<?php
session_start();
require_once '../functions.php';

if(isset($_POST["login"])){

    global $conn;

    $NISN = $_POST["NISN"];
    $password = $_POST["password"];

    // cek NISN
    $result = mysqli_query($conn, "SELECT * FROM users WHERE NISN = '$NISN'");

    if(mysqli_num_rows($result) === 1){

        // ambil data user
        $row = mysqli_fetch_assoc($result);

        // cek password
        if(password_verify($password, $row["password"])){

            // set session
            $_SESSION["login"] = true;
            $_SESSION["NISN"] = $row["NISN"];
            $_SESSION["role"] = $row["role"];

            // SIMPAN ROLE KE VARIABEL (INI KUNCI BIAR AMAN)
            $role = $row["role"];

            echo "<script>
                    alert('Login berhasil!');
                    if('$role' == 'admin'){
                        window.location.href = '../index.php';
                    } else {
                        window.location.href = '../index1.php';
                    }
                  </script>";
            exit;
        }
    }

    $error = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h1 text-align: center;>Halaman Login</h1>

<?php if(isset($error)) : ?>
    <p style="color:red;">NISN / Password salah!</p>
<?php endif; ?>

<form action="" method="post">

    <ul>
        <li>
            <label>NISN :</label>
            <input type="text" name="NISN" required>
        </li>

        <li>
            <label>Password :</label>
            <input type="password" name="password" required>
        </li>
<br>
        <li>
            <button type="submit" name="login" class="login-btn">Login</button>
        </li>
    </ul>

</form>

<p text-align: center>Belum punya akun? <a href="../registrasi/index.php">Register</a></p>
<p text-align: center>anda admin? <a href="../login/index1.php">Klik disini</a></p>

</body>
</html>