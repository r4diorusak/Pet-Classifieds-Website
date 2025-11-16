<?php
session_start();
include "../../config/koneksi.php";

  $link->query("UPDATE `halaman` SET `isi`='$_POST[isitxt]' WHERE `no`='$_POST[no_halamantxt]'");
   
   $_SESSION['berhasil']       = "Halaman berhasil di rubah.";
   header('location:../../halaman');

?>
