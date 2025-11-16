<?php
session_start();
include "../config/koneksi.php";

$result = $link->query("SELECT * FROM users where id_user=$_SESSION[id_user]");
$r = $result->fetch_array(MYSQLI_ASSOC);
$pass_baru=md5($_POST[pass1]);

if (empty($_POST[pass1]) OR empty($_POST[pass2])){
  $_SESSION['kesalahan']       = "Anda harus mengisikan semua data pada form Ganti Password.";
  header('location:../pengaturan');
}else{
  if ($_POST[pass1]==$_POST[pass2]){
    $link->query("UPDATE users SET password = '$pass_baru' where id_user=$_SESSION[id_user]");
	$_SESSION['berhasil']       = "Password berhasil di rubah.";
    header('location:../pengaturan');
  }
  else{
	$_SESSION['kesalahan']       = "Password baru yang Anda masukkan sebanyak dua kali belum cocok.";
     header('location:../pengaturan');
  }
}
?>
