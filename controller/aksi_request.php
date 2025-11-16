<?php
session_start();
include "../config/koneksi.php";

$namalengkap=str_replace(' ', '_',$_SESSION['namalengkap'].date("Y-m-d H-i-s"));
$extension = str_replace(' ', '_',$namalengkap.pathinfo($_FILES["gambartxt"], PATHINFO_EXTENSION));
move_uploaded_file($_FILES["gambartxt"]["tmp_name"],"../foto/rumah/". $extension."_". $_FILES["gambartxt"]["name"]);	
$destinationFilename="../foto/rumah/". $extension."_". $_FILES["gambartxt"]["name"];
	
	
	// Content type
	header('Content-Type: image/jpeg');
	// Get new sizes
	list($width, $height) = getimagesize($destinationFilename);	 
	if ($lebar < 600){
	$lebar = $width;
	$tinggi = $height;	
	}else{
	$lebar = $width*0.4;
	$tinggi = $height*0.4;
	}
	$newwidth = $lebar;
	$newheight = $tinggi;
	$thumb = imagecreatetruecolor($lebar, $tinggi);
	$source = imagecreatefromjpeg($destinationFilename);	 
	imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);

	imagejpeg($thumb, $destinationFilename, 95);
	imagedestroy($source);
	//---//
	
	$lokasi_img=trim("foto/rumah/" . $extension."_". $_FILES["gambartxt"]["name"]);		

  $link->query("INSERT INTO `adopt_request`(`id_kucing`, `id_user`, `tanggal`, `status_request`, `peliharaan_dirumah`, `makanan`, `tempat_tinggal`, `alasan`, `foto_rumah`)
				VALUES ('$_POST[idtxt]','$_SESSION[id_user]',NOW(),'request','$_POST[q1txt]','$_POST[q2txt]','$_POST[q3txt]','$_POST[q4txt]','$lokasi_img')");
  
  $_SESSION['berhasil']       = "Permintaan Adopsi berhasil dibuat.";
  header('location:../adopt');



?>
