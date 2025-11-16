<?php 
session_start();
$result = $link->query("SELECT * from kucing where id_kucing=$_GET[id]");
$pet = $result->fetch_array(MYSQLI_ASSOC);

$result_owner = $link->query("SELECT * from users where id_user=$pet[id_owner]");
$owner = $result_owner->fetch_array(MYSQLI_ASSOC);

?>


<br>
<section class="content">
<form name="login" action="controller/aksi_report.php" method="POST">
      <!-- Default box -->
      <div class="card card-solid">
	 
	  <input type="text" name="idtxt" value="<?php echo $_GET['id'];?>" hidden>
        <div class="card-body"><h1 class="txt txt_h1 u-vr6x"><img src="img/kucing100.png"> Report</h1>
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
			  
			  <input type="text" value="<?php echo $_SESSION['id_user'];?>" name="pelaportxt" hidden>
			  <input type="text" value="<?php echo $owner['id_user'];?>" name="terlaportxt" hidden>
             </div>
                <div class="card-tools">
                  <span class="input-group-append">
                      <button type="submit" class="btn btn-info" <?php if($_SESSION['leveluser']=="adopter"){echo"hidden";} ?>><i class="fas fa-hand-holding-heart" style="font-size: 32px;"></i> Kucing telah di Adopsi</button>
                    </span>
                </div>
              </div>
        <div class="form-group row">
            
			<textarea class="form-control" rows="6" name="reporttxt" ></textarea>                                
             </div>              
        </div>
       
		<div class="modal-footer">
              
              <input type="submit" class="btn btn-warning" value="Laporkan">
            </div>
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->
</form>
    </section>
