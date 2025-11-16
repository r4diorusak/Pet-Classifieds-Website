<?php
session_start();
include "../config/koneksi.php";


  $link->query("INSERT INTO `message`(`id_adopsi`, `tanggal`, `pesan`, `id_adopter`, `id_owner`, `id_pengirim`, `status`) 
								VALUES ('$_POST[idtxt]',NOW(),'$_POST[message]','$_POST[adoptertxt]','$_POST[ownertxt]','$_SESSION[id_user]', 'send')");
  header('location:../baca_message-'.$_POST['idtxt'].'.php');

?>
