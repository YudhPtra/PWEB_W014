<!DOCTYPE html>
<html>
<head>
	<title>Halaman Admin</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body style="background: #e74c3c;"> <?php 
	session_start();
	// cek apakah yang mengakses halaman ini sudah login sebagai ADMIN
	if($_SESSION['level'] == ""){
		header("location:index.php?pesan=gagal");
	} elseif ($_SESSION['level'] != "admin") {
        echo "<script>alert('Anda bukan Admin!'); window.location='index.php';</script>";
        exit;
    }
	?>
    <div class="kotak_login" style="width: 500px; text-align:center;">
        <h1>Halaman Admin</h1>
        <p>Halo <b><?php echo $_SESSION['username']; ?></b>, Anda telah login sebagai <b><?php echo $_SESSION['level']; ?></b>.</p>
        <p>Admin memiliki akses penuh untuk mengelola data user dan laporan.</p>
        <br>
        <a href="logout.php" class="tombol_login" style="background: #c0392b;">LOGOUT</a>
    </div>
</body>
</html>