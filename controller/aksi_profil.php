<?php
session_start();
include "../config/koneksi.php";
$namalengkap=str_replace(' ', '_',$_SESSION['namalengkap'].date("Y-m-d H-i-s"));

if(empty($_FILES['gambartxt']['tmp_name']) || !is_uploaded_file($_FILES['gambartxt']['tmp_name'])){
	  
		$link->query("UPDATE `users` SET `nama_lengkap`='$_POST[namatxt]',
								`no_hp`='$_POST[notelptxt]',														
								`jenis_kelamin`='$_POST[kelamintxt]',
								`alamat`='$_POST[alamattxt]',
								`kota`='$_POST[kotatxt]',
								`tgl_lahir`='$_POST[lahirtxt]'
								WHERE id_user=$_SESSION[id_user]");
							
		
		$_SESSION['berhasil']       = "Profil berhasil di rubah.";
		header('location:../akun');
	}else{
$extension = str_replace(' ', '_',$namalengkap.pathinfo($_FILES["gambartxt"], PATHINFO_EXTENSION));
move_uploaded_file($_FILES["gambartxt"]["tmp_name"],"../foto/profil/". $extension."_". $_FILES["gambartxt"]["name"]);	
$destinationFilename="../foto/profil/". $extension."_". $_FILES["gambartxt"]["name"];
	
	
	// Content type
	header('Content-Type: image/jpeg');
	// Get new sizes
	list($width, $height) = getimagesize($destinationFilename);	 
	
	$lebar = $width*0.4;
	$tinggi = $height*0.4;
	
	$newwidth = $lebar;
	$newheight = $tinggi;
	$thumb = imagecreatetruecolor($lebar, $tinggi);
	$source = imagecreatefromjpeg($destinationFilename);	 
	imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);

	imagejpeg($thumb, $destinationFilename, 95);
	imagedestroy($source);
	//---//
	
	$lokasi_img=trim("foto/profil/" . $extension."_". $_FILES["gambartxt"]["name"]);	
	$link->query("UPDATE `users` SET `nama_lengkap`='$_POST[namatxt]',
								`no_hp`='$_POST[notelptxt]',														
								`jenis_kelamin`='$_POST[kelamintxt]',
								`alamat`='$_POST[alamattxt]',
								`kota`='$_POST[kotatxt]',
								`tgl_lahir`='$_POST[lahirtxt]',
								`foto_profil`='$lokasi_img'
								WHERE id_user=$_SESSION[id_user]");
   
   $_SESSION['berhasil']       = "Profil berhasil di rubah.";
   header('location:../akun');
   
	}
  
?>
