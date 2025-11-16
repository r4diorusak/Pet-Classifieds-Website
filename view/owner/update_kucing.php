<?php 
session_start();
$result = $link->query("SELECT * from kucing where id_kucing=$_GET[id]");
$row = $result->fetch_array(MYSQLI_ASSOC);
?>

<br>
<section class="content">

      <!-- Default box -->
      <div class="card card-solid">
	  <div class="col-md-2"><br>
              <a class="btn" href="javascript: history.go(-1)"><i class="far fa-arrow-alt-circle-left" style="font-size: 18px;"></i> Kembali</a>			 
			 </div> <hr>
        <div class="card-body">
		
          <div class="row">
            <div class="col-12 col-sm-6">  
		 <form method="POST" enctype="multipart/form-data" action="controller/owner/aksi_update_kucing.php">
				  <div class="form-group">
					<label>Foto Kucing</label>
					<input type="file" accept="image/jpeg" class="form-control" id="imgupload" name="gambartxt" hidden>
					<a href="#" onclick="$('#imgupload').trigger('click'); return false;"><img src="<?php echo $row['foto'];?>" width="100%" class="img"></a>
				</div>
				
			</div>
            <div class="col-12 col-sm-6">
              <h3 style="font-size:30px;"> Update Kucing</h3>

			<!-- /.description -->
              <div class="row mt-4">
            
            <div class=" col-md-12">
              
              <div class="" id="product-comments" role="tabpanel" aria-labelledby="product-comments-tab"> 
			
			  </div>
			
              <div class="form-group">
				<input type="text" name="idtxt" value="<?php echo $row['id_kucing'];?>" hidden>
				<label>Nama Kucing</label>			  
				<input type="text" class="form-control" name="namatxt" placeholder="Nama Kucing" value="<?php echo $row['nama'];?>" required>
				</div>
			<div class="form-group">
				<label>Jenis Kelamin</label>
					<select class="form-control" name="kelamintxt">					
						<option value="<?php echo $row['jenis_kelamin'];?>" required> > <?php echo $row['jenis_kelamin'];?></option> 
						<option value="jantan">Jantan</option>				  
						<option value="betina">Betina</option>				 
					</select>	
			</div>
			 <div class="form-group">	
				<label>Umur</label>			  
				<input type="text" class="form-control" name="umurtxt" placeholder="Umur Kucing" value="<?php echo $row['umur'];?>" required>
				</div>
				 <div class="form-group">	
				<label>Deskripsi</label>			  
				<textarea class="form-control" rows="3" name="kettxt" required><?php echo $row['keterangan']; ?></textarea>
				</div>
            </div>
          </div>
		   <div class="mt-4">
    		<button type="post" class="btn btn-primary btn-lg btn-flat"><i class="far fa-save" style="font-size: 22px;"></i> Update</button>

                 </form>
              </div>
            </div>
          </div>
        
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->

    </section>
<script>
$('#OpenImgUpload').click(function(){ $('#imgupload').trigger('click'); });
</script>