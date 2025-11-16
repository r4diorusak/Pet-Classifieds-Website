<?php
$result_adopter = $link->query("SELECT COUNT(status) as notifikasi FROM `message` where status='send' and id_adopter='$_SESSION[id_user]'");
$r = $result_adopter->fetch_array(MYSQLI_ASSOC);

$result_owner = $link->query("SELECT COUNT(status) as notifikasi FROM `message` where status='send' and id_owner='$_SESSION[id_user]'");
$rw = $result_owner->fetch_array(MYSQLI_ASSOC);

?>
<div class="wrapper">
  <header class="main-header">
    <!-- Logo -->   
  <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
    <div class="container">
      <a href="home" class="navbar-brand">
        <img src="img/kucing42.png" alt="AdminLTE Logo" class="brand-image"/>
        <span class="brand-text font-weight-light">ADOPCING</span>
      </a>

      <!-- Right navbar links -->
      <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
         <li class="nav-item">
            <a href="home" class="nav-link">Home</a>
          </li>
		  <li class="nav-item">
            <a href="kontak" class="nav-link">Kontak</a>
          </li>
          <li class="nav-item">
            <a href="tentang" class="nav-link">Tentang</a>
          </li>
		 
		  <?php
		  
		  if ($_SESSION['leveluser']=="adopter" and $_SESSION['status_akun']=="aktif"){
		  if($r['notifikasi']==0){$pesan_notif="";
		  }else{
			  $pesan_notif='<span class="badge badge-danger navbar-badge">'.$r['notifikasi'].'</span>';
		  }
		
		  echo'
		 <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="fas fa-grip-lines-vertical" style="font-size: 14px;"></i>
            </a>
          </li>
		  <li class="nav-item">
            <a href="adopt" class="nav-link">
              <i class="far fa-clipboard" style="font-size: 14px;"></i>
				Adopsi 
            </a>
          </li>
		  <li class="nav-item">
            <a href="message" class="nav-link">
              <i class="far fa-comments"></i>
				Message '.$pesan_notif.'
            </a>
          </li>
		  <li class="nav-item">
            <a href="akun" class="nav-link">
              <i class="far fa-user-circle" style="font-size: 14px;"></i>
				Profil
            </a>
          </li>
		  ';
			  
			  }
			  
		if ($_SESSION['leveluser']=="owner" and $_SESSION['status_akun']=="aktif"){
		  if($rw['notifikasi']==0){$pesan_notif="";
		  }else{
			  $pesan_notif='<span class="badge badge-danger navbar-badge">'.$rw['notifikasi'].'</span>';
		  }
		  echo'
		 <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="fas fa-grip-lines-vertical" style="font-size: 14px;"></i>
            </a>
          </li>
		  <li class="nav-item">
            <a href="m_kucing" class="nav-link">
              <i class="far fa-clipboard" style="font-size: 14px;"></i>
				Manage Kucing 
            </a>
          </li>
		  <li class="nav-item">
            <a href="request" class="nav-link">
              <i class="far fa-comments"></i>
				Manage Adopt Request '.$pesan_notif.'
            </a>
          </li>
		  <li class="nav-item">
            <a href="akun" class="nav-link">
              <i class="far fa-user-circle" style="font-size: 14px;"></i>
				Profil
            </a>
          </li>
		  ';
			  
			  }
		
	if ($_SESSION['leveluser']=="admin"){
		  
		  echo'
		 <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="fas fa-grip-lines-vertical" style="font-size: 14px;"></i>
            </a>
          </li>
		  <li class="nav-item">
            <a href="dashboard" class="nav-link">
              <i class="fas fa-columns" style="font-size: 14px;"></i>
				Dashboard 
            </a>
          </li>
		  <li class="nav-item">
            <a href="halaman" class="nav-link">
              <i class="fas fa-columns" style="font-size: 14px;"></i>
				Manage Halaman 
            </a>
          </li>
		  <li class="nav-item">
            <a href="issue" class="nav-link">
              <i class="fas fa-exclamation" style="font-size: 14px;"></i>
				Manage Report Issue 
            </a>
          </li>
		  <li class="nav-item">
            <a href="m_akun" class="nav-link">
             <i class="fas fa-users" style="font-size: 14px;"></i>
				Manage Akun
            </a>
          </li>
		  <li class="nav-item">
            <a href="akun" class="nav-link">
              <i class="far fa-user-circle" style="font-size: 14px;"></i>
				Profil
            </a>
          </li>
		  ';
			  
			  }		
		  
if ($_SESSION['namauser']==true ){
		  
		  echo'<li class="nav-item">
				
            <a href="logout.php" class="nav-link" >
			<i class="fas fa-sign-out-alt" style="font-size: 14px;"></i> Log Out</a>
				</li>';
			  
			  }else{
		echo'<li class="nav-item">
            <a href="#" class="nav-link" data-toggle="modal" data-target="#modal-default">
			Login</a>
			</li>
		  ';
			  }
		  ?>
		  <li>
		  </li>
      </ul>
	  
    </div>
  </nav>
  </header>
  <?php
if($_SESSION['kesalahan']==true){
		
echo "<div class='alert alert-warning'>$_SESSION[kesalahan]</div>";
$_SESSION['kesalahan']="";
	}
	
if($_SESSION['berhasil']==true){
		
echo "<div class='alert alert-success'>$_SESSION[berhasil]</div>";

$_SESSION['berhasil']="";
	}
?>	
 
</div>  
 
