;
 \'<?php
session_start();
require_once 'config/koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

if (empty($email) && empty($password)) {
    echo "<script>
            alert('Data tidak boleh kosong.');
            window.location.href = 'login.php';
        </script>";
} else {
    # cek email
    $cek = $con->query("SELECT * FROM user WHERE email = '$email'");
    # rowCount -> jumlah baris yang dihasilkan dari query
    if ($cek->rowCount() == 0) {
        # email tidak ada
        echo "<script>
            alert('email tidak terdaftar.');
            window.location.href = 'login.php';
        </script>";
    } else {
        # email ada, cek password
        $data = $cek->fetch(); // mengambil data db

        if (password_verify($password, $data['password'])) {
            # password benar, buat session
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['email'] = $data['email'];
            $_SESSION['role'] = $data['role'];

            echo "<script>
                    alert('berhasil.');
                    window.location.href = 'index.php';
                </script>";
        } else {
            # password salah
            echo "<script>
                    alert('email / password salah.');
                    window.location.href = 'login.php';
                </script>";
        }
    }
}
