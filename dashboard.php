<?php 
session_start();
// Cek apakah user sudah login
if($_SESSION['status'] != "login"){
	header("location:login.php?pesan=belum_login");
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Dashboard User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="#">Sistem Sekolah</a>
        <div class="d-flex">
            <span class="navbar-text text-white me-3">
                Halo, <b><?php echo $_SESSION['nama']; ?></b>
            </span>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
      </div>
    </nav>

    <div class="container mt-5">
        <div class="card text-center">
            <div class="card-header">
                Halaman Dashboard
            </div>
            <div class="card-body">
                <h5 class="card-title">Selamat Datang di Sistem Manajemen User</h5>
                <p class="card-text">Anda berhasil login sebagai <strong><?php echo $_SESSION['username']; ?></strong>.</p>
                
                <hr>
                <p>Silahkan pilih menu di bawah ini:</p>
                <a href="cetak.php" class="btn btn-primary" target="_blank">Lihat Laporan PDF</a>
            </div>
            <div class="card-footer text-muted">
                Login session active
            </div>
        </div>
    </div>

</body>
</html>