<?php 
session_start();
include 'koneksi.php';
 
$username = $_POST['username'];
$password = $_POST['password']; // Password yang diinput user (misal: admin123)
 
// 1. Cari dulu usernamenya ada atau tidak
$login = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
$cek = mysqli_num_rows($login);
 
if($cek > 0){
    $data = mysqli_fetch_assoc($login);

    // 2. Cek Passwordnya cocok gak sama Hash di database?
    // password_verify(password_ketikan, password_hash_database)
    if(password_verify($password, $data['password'])){

        // JIKA PASSWORD BENAR, BARU CEK LEVEL
        if($data['level']=="admin"){
            $_SESSION['username'] = $username;
            $_SESSION['level'] = "admin";
            header("location:halaman_admin.php");
    
        }else if($data['level']=="pegawai"){
            $_SESSION['username'] = $username;
            $_SESSION['level'] = "pegawai";
            header("location:halaman_pegawai.php");
    
        }else if($data['level']=="pengurus"){
            $_SESSION['username'] = $username;
            $_SESSION['level'] = "pengurus";
            header("location:halaman_pengurus.php");
        }

    } else {
        // Password Salah
        header("location:index.php?pesan=gagal");
    }
}else{
    // Username Tidak Ditemukan
    header("location:index.php?pesan=gagal");
}
?>