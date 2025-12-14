<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun Baru</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
 
    <div class="kotak_login" style="width: 400px;">
        <p class="tulisan_login">Form Pendaftaran</p>
 
        <form action="proses_register.php" method="post">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form_login" required>

            <label>Username</label>
            <input type="text" name="username" class="form_login" required>
 
            <label>Password</label>
            <input type="password" name="password" class="form_login" required>

            <label>Daftar Sebagai</label>
            <select name="level" class="form_login" required>
                <option value="">-- Pilih Level --</option>
                <option value="admin">Admin</option>
                <option value="pegawai">Pegawai</option>
                <option value="pengurus">Pengurus</option>
            </select>
 
            <input type="submit" class="tombol_login" value="DAFTAR SEKARANG">
 
            <br/>
            <br/>
            <center>
                <a href="index.php">Kembali ke Login</a>
            </center>
        </form>
        
    </div>
 
</body>
</html>