<!DOCTYPE html>
<html>
<head>
	<title>Halaman Pengurus</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body style="background: #f1c40f;"> <?php 
	session_start();
	// cek apakah yang mengakses halaman ini sudah login sebagai PENGURUS
	if($_SESSION['level'] == ""){
		header("location:index.php?pesan=gagal");
	} elseif ($_SESSION['level'] != "pengurus") {
        echo "<script>alert('Anda bukan Pengurus!'); window.location='index.php';</script>";
        exit;
    }
	?>
    <div class="kotak_login" style="width: 500px; text-align:center;">
        <h1>Halaman Pengurus</h1>
        <p>Halo <b><?php echo $_SESSION['username']; ?></b>, Anda telah login sebagai <b><?php echo $_SESSION['level']; ?></b>.</p>
        <p>Pengurus bertugas memantau stok barang dan inventaris.</p>
        <br>
        <a href="logout.php" class="tombol_login" style="background: #f39c12;">LOGOUT</a>
    </div>
</body>
</html>