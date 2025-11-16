<?php
session_start();
include "../config/koneksi.php";


  $link->query("INSERT INTO `report`(`keterangan`, `id_pelapor`, `id_terlapor`) 
								VALUES ('$_POST[reporttxt]','$_POST[pelaportxt]','$_POST[terlaportxt]')");  $_SESSION['berhasil']       = "Laporan berhasil dibuat.";
  header('location:../cari');



?>
