<?php
session_start();
include "../config/koneksi.php";

if ($_POST['pass1txt']==$_POST['pass2txt']){
	
	$link->query("INSERT INTO `users`(`username`, `password`, `nama_lengkap`, `status_akun`, `email`, `no_hp`, `jenis_kelamin`, `alamat`, `kota`, `tgl_lahir`,`level`) 
								VALUES ('$_POST[emailtxt]','".md5($_POST['pass1txt'])."','$_POST[namatxt]','aktif','$_POST[emailtxt]','$_POST[nohptxt]','$_POST[kelamintxt]','$_POST[alamattxt]','$_POST[kotatxt]','$_POST[tanggaltxt]','$_POST[tipetxt]')");
								

   
   $_SESSION['berhasil']       = "Akun berhasil dibuat silahkan login.";
   header('location:../home');
}else{
   $_SESSION['kesalahan']       = "Password dan Ulangi Password tidak sama ulangi lagi !";
   header('location:../daftar');
} 
  
  
?>
