<?php
session_start();
include "config/koneksi.php";

  $link->query("DELETE FROM `kucing` WHERE `id_kucing`='$_GET[id]'");
   
   $_SESSION['berhasil']       = "Berhasil menghapus data kucing.";
   header('location:m_kucing');

?>
