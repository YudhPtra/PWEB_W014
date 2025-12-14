<?php 
$host = "sql300.infinityfree.com";
$user = "if0_40208473";
$pass = "9R7UNP86JpQc";
$db   = "if0_40208473_w014_db"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);
 
if (mysqli_connect_errno()){
	echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>