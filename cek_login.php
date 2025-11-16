<?php
error_reporting(0);
include "config/koneksi.php";
function antiinjection($data, $link){
  $filter_sql = $link->real_escape_string(stripslashes(strip_tags(htmlspecialchars($data,ENT_QUOTES))));
  return $filter_sql;
}

$username = antiinjection($_POST['username'], $link);
$pass     = antiinjection(md5($_POST['password']), $link);

$result_login = $link->query("SELECT * FROM users WHERE username='$username' AND password='$pass'");
$ketemu = $result_login->num_rows;
$r = $result_login->fetch_array(MYSQLI_ASSOC);


// Apabila username dan password ditemukan
if ($ketemu > 0){
  session_start();
  
  $_SESSION[namauser]     = $r[username];
  $_SESSION[id_user]       = $r[id_user];
  $_SESSION[passuser]     = $r[password];
  $_SESSION[leveluser]    = $r[level];
  $_SESSION[status_akun]  = $r[status_akun];
  
  if ($_SESSION['leveluser']=="admin"){header('location:dashboard');}
  if ($_SESSION['leveluser']=="owner"){header('location:home');}
  if ($_SESSION['leveluser']=="adopter"){header('location:home');}
}else{
  	session_start();	
	$_SESSION['kesalahan']       = "Oops! Username / Password Salah.";
	header('location:home');
}
?>
