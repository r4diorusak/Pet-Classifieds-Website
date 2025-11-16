<?php
session_start();
include "../../config/koneksi.php";
$namalengkap=str_replace(' ', '_',$_SESSION['namalengkap'].date("Y-m-d H-i-s"));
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
	
	$link->query("INSERT INTO `kucing`(`foto`, `nama`, `tanggal_upload`, `status`, `id_owner`, `jenis_kelamin`, `umur`, `keterangan`) 
				VALUES ('$lokasi_img','$_POST[namatxt]',NOW(),'aktif','$_SESSION[id_user]','$_POST[kelamintxt]','$_POST[umurtxt]','$_POST[kettxt]')");   $_SESSION['berhasil']       = "Data Kucing berhasil ditambahkan.";
   header('location:../../m_kucing');
   
  
?>
