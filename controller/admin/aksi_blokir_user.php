<?php
session_start();
include "config/koneksi.php";

  $link->query("UPDATE `users` SET `status_akun`='blokir' WHERE `id_user`='$_GET[id]'");
   
   $_SESSION['berhasil']       = "User telah di blokir.";
   header('location:m_akun');

?>
