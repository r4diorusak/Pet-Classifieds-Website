<?php 
session_start();
$result = $link->query("SELECT * from kucing where id_kucing=$_GET[id]");
$row = $result->fetch_array(MYSQLI_ASSOC);

$result_about = $link->query("SELECT * from kucing a, users b where a.id_owner=id_user and id_kucing=$_GET[id]");
$pet = $result_about->fetch_array(MYSQLI_ASSOC);

$result_cek = $link->query("SELECT * from adopt_request where id_kucing=$_GET[id]");
$adp = $result_cek->fetch_array(MYSQLI_ASSOC);
$jumpa = $result_cek->num_rows;

?>

<br>
<section class="content">

      <!-- Default box -->
      <div class="card card-solid">
        <div class="card-body">
          <div class="row">
            <div class="col-12 col-sm-6">
              
              <div class="col-12">
                <img src="<?php echo $row['foto'];?>" class="product-image" alt="Product Image">
              </div>
              
            </div>
            <div class="col-12 col-sm-6">
              <h3 style="font-size:30px;"><?php echo $row['nama'];?></h3>
             

             
 
             
			<!-- /.description -->
              <div class="row mt-4">
            <nav class="w-100">
              <div class="nav nav-tabs" id="product-tab" role="tablist">
                <a class="nav-item nav-link active" id="product-desc-tab" data-toggle="tab" href="#product-desc" role="tab" aria-controls="product-desc" aria-selected="true">Description</a>
                <a class="nav-item nav-link" id="product-comments-tab" data-toggle="tab" href="#product-comments" role="tab" aria-controls="product-comments" aria-selected="false">About</a>
                
              </div>
            </nav>
            <div class="tab-content p-3" id="nav-tabContent">
              <div class="tab-pane fade show active" id="product-desc" role="tabpanel" aria-labelledby="product-desc-tab"> 
			   <p>
			  <?php echo $row['keterangan'];?>
			  </p>
			  </div>
              <div class="tab-pane fade" id="product-comments" role="tabpanel" aria-labelledby="product-comments-tab"> 
			
				  <span style="font-size: 16px;">Nama Kucing : <?php echo $pet['nama'];?></span><br>
				  <span style="font-size: 16px;">Jenis Kelamin : <?php echo $pet['jenis_kelamin'];?></span><br>
				  <span style="font-size: 16px;">Umur : <?php echo $pet['umur'];?></span><br>
				  <span style="font-size: 16px;">Kota : <?php echo $pet['kota'];?></span><br>
				  <span style="font-size: 16px;">Owner : <?php echo $pet['nama_lengkap'];?></span><br>
            
			  </div>
              
            </div>
          </div>
		   <div class="mt-4"><form method="post">
    		<?php 
			
			if($_SESSION['leveluser']=="adopter" and $jumpa == ""){	
				echo'<a href="pertanyaan-'.$_GET['id'].'.php" class="btn btn-primary btn-lg btn-flat"><i class="far fa-clipboard" style="font-size: 22px;"></i> Adoption Request</a>
					<a href="report-'.$_GET['id'].'.php" class="btn btn-primary btn-lg btn-flat"><i class="fa fa-exclamation" style="font-size: 22px;"></i> Report Issue</a>
				';
			}else if($_SESSION['leveluser']=="adopter" and $jumpa > 0){
				echo'<a href="baca_message-'.$adp['id_adopsi'].'.php" class="btn btn-primary btn-lg btn-flat"><i class="far fa-comments" style="font-size: 22px;"></i> Message</a>
					<a href="report-'.$_GET['id'].'.php" class="btn btn-primary btn-lg btn-flat"><i class="fa fa-exclamation" style="font-size: 22px;"></i> Report Issue</a>
				';
				
			}else if($_SESSION['leveluser']=="owner"){
				echo '';
				
				
			}else{
				echo'<a href="#" class="btn btn-primary btn-lg btn-flat" data-toggle="modal" data-target="#modal-default"><i class="far fa-clipboard" style="font-size: 22px;"></i> Adoption Request</a>
				<a href="#" class="btn btn-primary btn-lg btn-flat" data-toggle="modal" data-target="#modal-default"><i class="fa fa-exclamation" style="font-size: 22px;"></i> Report Issue</a>
				';
				
			}
			?>	
				
                
                 </form>
              </div>
            </div>
          </div>
        
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->

    </section>
