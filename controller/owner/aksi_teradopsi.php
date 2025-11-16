<?php
session_start();
include "config/koneksi.php";
		
	$link->query("UPDATE `kucing` SET `status`='teradopsi'
						WHERE id_kucing='$_GET[id]'");
	
	$link->query("UPDATE `adopt_request` SET `status_request`='Complete'
						WHERE id_kucing='$_GET[id]'");   $_SESSION['berhasil']       = "Status Kucing telah di rubah.";
   header('location:request');
   
  
?>
