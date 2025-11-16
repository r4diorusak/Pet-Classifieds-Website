<?php
session_start();
include "../../config/koneksi.php";
$namalengkap=str_replace(' ', '_',$_SESSION['namalengkap'].date("Y-m-d H-i-s"));

if(empty($_FILES['gambartxt']['tmp_name']) || !is_uploaded_file($_FILES['gambartxt']['tmp_name'])){
	  
		$link->query("UPDATE `kucing` SET `nama`='$_POST[namatxt]',
								`tanggal_upload`=NOW(),
								`id_owner`='$_SESSION[id_user]',
								`jenis_kelamin`='$_POST[kelamintxt]',
								`umur`='$_POST[umurtxt]',
								`keterangan`='$_POST[kettxt]' 
								WHERE id_kucing='$_POST[idtxt]'");

		$_SESSION['berhasil']       = "Data Kucing berhasil di rubah.";
		header('location:../../m_kucing');
   
	}else{
$extension = str_replace(' ', '_',$namalengkap.pathinfo($_FILES["gambartxt"], PATHINFO_EXTENSION));
move_uploaded_file($_FILES["gambartxt"]["tmp_name"],"../../foto/". $extension."_". $_FILES["gambartxt"]["name"]);	
$destinationFilename="../../foto/". $extension."_". $_FILES["gambartxt"]["name"];
	
	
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
	
	$lokasi_img=trim("foto/" . $extension."_". $_FILES["gambartxt"]["name"]);		
	$link->query("UPDATE `kucing` SET `foto`='$lokasi_img',
								`nama`='$_POST[namatxt]',
								`tanggal_upload`=NOW(),
								`id_owner`='$_SESSION[id_user]',
								`jenis_kelamin`='$_POST[kelamintxt]',
								`umur`='$_POST[umurtxt]',
								`keterangan`='$_POST[kettxt]' 
								WHERE id_kucing='$_POST[idtxt]'");   $_SESSION['berhasil']       = "Data Kucing berhasil di rubah.";
   header('location:../../m_kucing');
   
	}
?>
