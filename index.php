<!DOCTYPE html>
<html>
<head>
	<title>Login Sistem Manajemen User</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
 
	<div class="kotak_login">
		<p class="tulisan_login">Silahkan Login</p>
 
		<?php 
		if(isset($_GET['pesan'])){
			if($_GET['pesan']=="gagal"){
				echo "<div class='alert'>Username dan Password tidak sesuai !</div>";
			} else if($_GET['pesan']=="logout"){
				echo "<div class='alert' style='background: #d4edda; color: #155724;'>Anda telah berhasil logout</div>";
			} else if($_GET['pesan']=="belum_login"){
				echo "<div class='alert' style='background: #fff3cd; color: #856404;'>Anda harus login dulu untuk mengakses halaman ini</div>";
			}
		}
		?>
 
		<form action="cek_login.php" method="post">
			<label>Username</label>
			<input type="text" name="username" class="form_login" placeholder="Username .." required="required">
 
			<label>Password</label>
			<input type="password" name="password" class="form_login" placeholder="Password .." required="required">
 
			<input type="submit" class="tombol_login" value="LOGIN">
 
			<br/>
			<br/>
			<center>
                <a href="register.php" style="text-decoration: none; color: #333; font-size: 10pt;">Belum punya akun? <b>Daftar Sini</b></a>
			</center>
		</form>
		
	</div>
 
</body>
</html>