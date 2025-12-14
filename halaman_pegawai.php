<!DOCTYPE html>
<html>
<head>
	<title>Halaman Pegawai</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body style="background: #3498db;"> <?php 
	session_start();
	// cek apakah yang mengakses halaman ini sudah login sebagai PEGAWAI
	if($_SESSION['level'] == ""){
		header("location:index.php?pesan=gagal");
	} elseif ($_SESSION['level'] != "pegawai") {
        echo "<script>alert('Anda bukan Pegawai!'); window.location='index.php';</script>";
        exit;
    }
	?>
    <div class="kotak_login" style="width: 500px; text-align:center;">
        <h1>Halaman Pegawai</h1>
        <p>Halo <b><?php echo $_SESSION['username']; ?></b>, Anda telah login sebagai <b><?php echo $_SESSION['level']; ?></b>.</p>
        <p>Pegawai bertugas melakukan input data transaksi harian.</p>
        <br>
        <a href="logout.php" class="tombol_login" style="background: #2980b9;">LOGOUT</a>
    </div>
</body>
</html>