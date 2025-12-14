<?php 
include 'koneksi.php';

$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$level    = $_POST['level'];

// Cek apakah username sudah ada?
$cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
if(mysqli_num_rows($cek_user) > 0){
    echo "<script>
            alert('Username sudah terdaftar! Ganti yang lain.');
            window.location='register.php';
          </script>";
    exit; // Berhenti disini
}

// ENKRIPSI PASSWORD (HASHING)
// Mengubah 'rahasia123' menjadi '$2y$10$.....'
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Masukkan ke Database
$query = "INSERT INTO users (nama, username, password, level) VALUES ('$nama', '$username', '$password_hash', '$level')";
$hasil = mysqli_query($koneksi, $query);

if($hasil){
    echo "<script>
            alert('Pendaftaran Berhasil! Silahkan Login.');
            window.location='index.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal Mendaftar!');
            window.location='register.php';
          </script>";
}
?>