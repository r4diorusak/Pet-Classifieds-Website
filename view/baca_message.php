<?php 
session_start();

$result = $link->query("SELECT * from message a, users b where a.id_owner=b.id_user and id_adopsi=$_GET[id]");
$row = $result->fetch_array(MYSQLI_ASSOC);

$result_kucing = $link->query("SELECT * from kucing a, adopt_request b where a.id_kucing=b.id_kucing and id_adopsi=$_GET[id]");
$pet = $result_kucing->fetch_array(MYSQLI_ASSOC);

$result_owner = $link->query("SELECT * from users where id_user=$pet[id_owner]");
$owner = $result_owner->fetch_array(MYSQLI_ASSOC);

$result_request = $link->query("SELECT * from adopt_request where id_adopsi=$row[id_adopsi]");
$req = $result_request->fetch_array(MYSQLI_ASSOC);

$result_notif = $link->query("SELECT id_pengirim FROM `message` WHERE `id_pesan` IN ( SELECT MAX(`id_pesan`) FROM `message` GROUP BY `id_adopsi` ) and id_adopsi=$_GET[id]");
$ntf = $result_notif->fetch_array(MYSQLI_ASSOC);


if ($_SESSION['id_user']!=$ntf['id_pengirim']){
$link->query("UPDATE message SET status='read' where id_adopsi=$_GET[id]");
}
?>
<br>
<section class="content">
<div class="card card-prirary cardutline direct-chat direct-chat-primary">
			 <div class="col-md-2"><br>
              <a class="btn" href="javascript: history.go(-1)"><i class="far fa-arrow-alt-circle-left" style="font-size: 18px;"></i> Kembali</a>			 
			 </div> <hr>
              <div class="row card-header">
                
              
              <div class="col-md-2">
                <img src="<?php echo $pet['foto'];?>" class="img">
              </div>
              
           
            <div class="col-md-8">
              <span style="font-size: 16px;">Nama Kucing : <?php echo $pet['nama'];?></span><br>
			  <span style="font-size: 16px;">Jenis Kelamin : <?php echo $pet['jenis_kelamin'];?></span><br>
			  <span style="font-size: 16px;">Umur : <?php echo $pet['umur'];?></span><br>
			  <span style="font-size: 16px;">Kota : <?php echo $owner['kota'];?></span><br>
			  <span style="font-size: 16px;">Owner : <?php echo $owner['nama_lengkap'];?></span><br>
			  <span style="font-size: 16px;">Deskripsi : <p>" <?php echo $pet['keterangan'];?> "</p></span>
			  
             </div>
			
			 
                <div class="card-tools">
                  <span class="input-group-append">
                      <a href="teradopsi-<?php echo $pet['id_kucing']; ?>.php" class="btn btn-info" <?php if($_SESSION['leveluser']=="adopter" or $pet['status']=="teradopsi"){echo"hidden";} ?>><i class="fas fa-hand-holding-heart" style="font-size: 32px;"></i> Kucing telah di Adopsi</a>
                    </span>
                  
                 <h3 class="card-title">  <?php if($pet['status']=="teradopsi"){echo'<i class="fas fa-check" style="font-size: 18px;"></i> Kucing Telah Diadopsi';} ?></h3>
                 <br>  <a href="#" class="btn btn-info" data-toggle="modal" data-target="#modal-request" <?php if($_SESSION['leveluser']=="adopter" or $pet['status']=="teradopsi"){echo"hidden";} ?>> <i class="fas fa-search" style="font-size: 18px;"></i> Lihat Detail Request</a>
				 
           
           
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <!-- Conversations are loaded here -->
                <div class="direct-chat-messages">
                  <!-- Message. Default to the left -->
				  <?php
				$result_tampil = $link->query("SELECT * from message a, users b where a.id_pengirim=b.id_user and id_adopsi=$_GET[id] ORDER BY tanggal");
				while ($r = $result_tampil->fetch_array(MYSQLI_ASSOC)){
				$date = date_create($r['tanggal']);
				if($r['id_pengirim']==$_SESSION['id_user']){
				echo '
					 <div class="direct-chat-msg right">
                    <div class="direct-chat-infos clearfix">
                      <span class="direct-chat-name float-right">'.$r['nama_lengkap'].'</span>
                      <span class="direct-chat-timestamp float-left">'.date_format($date,"d F Y g:ia ").'</span>
                    </div>
                    <!-- /.direct-chat-infos -->
                    <img class="direct-chat-img" src='.$r['foto_profil'].' alt="Message User Image">
                    <!-- /.direct-chat-img -->
                    <div class="direct-chat-text">
                     <p>'.$r['pesan'].'</p>
                    </div>
                    <!-- /.direct-chat-text -->
                  </div>     
					';
					}else{
					echo'
				  <div class="direct-chat-msg">
                    <div class="direct-chat-infos clearfix">
                      <span class="direct-chat-name float-left">'.$r['nama_lengkap'].'</span>
                      <span class="direct-chat-timestamp float-right">'.date_format($date,"d F Y g:ia ").'</span>
                    </div>
                   
                    <img class="direct-chat-img" src='.$r['foto_profil'].' alt="Message User Image">
                    
                    <div class="direct-chat-text">
                      <p>'.$r['pesan'].'</p>
                    </div>
                   
                  </div>
					';	
						
					}
					}
				  ?>

                </div>
              </div>
              <!-- /.card-body -->
              <div class="card-footer">
                <form action="controller/aksi_kirim_pesan.php" method="post">
                  <input type="text" name="idtxt" value="<?php echo $_GET['id'];?>" hidden>
				  <input type="text" name="ownertxt" value="<?php echo $pet['id_owner'];?>" hidden>
				  <input type="text" name="adoptertxt" value="<?php echo $_SESSION['id_user'];?>" hidden>
				  <div class="input-group">
                    <input type="text" name="message" placeholder="Type Message ..." class="form-control">
                    <span class="input-group-append">
                      <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                    </span>
					
                  </div>
                </form>
              </div>
              <!-- /.card-footer-->
            </div>
</section>