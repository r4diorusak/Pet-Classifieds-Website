
<?php
include "config/koneksi.php";
include "config/library.php";
include "config/fungsi_indotgl.php";
include "config/fungsi_combobox.php";
include "config/class_paging.php";
include "config/fungsi_rupiah.php";



$aksi="";
if(isset($_GET['aksi']))
	$aksi=$_GET['aksi'];

// Bagian Home
elseif ($_GET[module]==''){
    include "view/home.php"; 
}

elseif ($_GET[module]=='daftar'){
    include "view/daftar.php"; 
}

elseif ($_GET[module]=='akun'){
    include "view/akun.php"; 
}

elseif ($_GET[module]=='pengaturan'){
    include "view/pengaturan.php"; 
}

elseif ($_GET[module]=='kontak'){
    include "view/kontak.php"; 
}

elseif ($_GET[module]=='tentang'){
    include "view/tentang.php"; 
}

elseif ($_GET[module]=='cari'){
    include "view/cari.php"; 
}

elseif ($_GET[module]=='hasil_cari'){
    include "view/hasil_cari.php"; 
}

elseif ($_GET[module]=='detail_kucing'){
    include "view/detail_kucing.php"; 
}

elseif ($_GET[module]=='report'){
    include "view/report.php"; 
}

elseif ($_GET[module]=='pertanyaan'){
    include "view/pertanyaan.php"; 
}

elseif ($_GET[module]=='adopt'){
    include "view/adopt.php"; 
}

elseif ($_GET[module]=='message'){
    include "view/message.php"; 
}

elseif ($_GET[module]=='baca_message'){
    include "view/baca_message.php"; 
}

//owner
elseif ($_GET[module]=='request'){
    include "view/owner/adopt_request.php"; 
}

elseif ($_GET[module]=='m_kucing'){
    include "view/owner/kucing.php"; 
}

elseif ($_GET[module]=='teradopsi'){
     include "controller/owner/aksi_teradopsi.php";
}

elseif ($_GET[module]=='tambah_kucing'){
    include "view/owner/tambah_kucing.php"; 
}

elseif ($_GET[module]=='update_kucing'){
    include "view/owner/update_kucing.php"; 
}

elseif ($_GET[module]=='hapus_kucing'){
  if ($_SESSION['leveluser']=='owner'){
    include "controller/owner/aksi_hapus_kucing.php";
  }
}

// Admin
elseif ($_GET[module]=='halaman'){
  if ($_SESSION['leveluser']=='admin'){
    include "view/admin/halaman.php";
  }
}

elseif ($_GET[module]=='dashboard'){
  if ($_SESSION['leveluser']=='admin'){
    include "view/admin/dashboard.php";
  }
}

elseif ($_GET[module]=='detail_halaman'){
  if ($_SESSION['leveluser']=='admin'){
    include "view/admin/detail_halaman.php";
  }
}

elseif ($_GET[module]=='m_akun'){
  if ($_SESSION['leveluser']=='admin'){
    include "view/admin/m_akun.php";
  }
}

elseif ($_GET[module]=='blokir_user'){
  if ($_SESSION['leveluser']=='admin'){
    include "controller/admin/aksi_blokir_user.php";
  }
}

elseif ($_GET[module]=='buka_blokir_user'){
  if ($_SESSION['leveluser']=='admin'){
    include "controller/admin/aksi_buka_blokir_user.php";
  }
}

elseif ($_GET[module]=='issue'){
  if ($_SESSION['leveluser']=='admin'){
    include "view/admin/issue.php";
  }
}

// Apabila modul tidak ditemukan
else{
   include "view/404.php"; 
}
?>


