<?php
include "config/koneksi.php";
?>
<!-- Content Header (Page header) -->

    <div class="content-header">
      <div class="container">
	  
	 <form method="POST" class="cari" action="hasil_cari">
  <input type="text"  placeholder="Cari Lokasi Kucing" name="search">
  <button type="submit"><i class="fa fa-search"></i> Cari</button>
</form>
	  
    
    </div>
  
  </div>
  <!-- /.content-wrapper -->

        <div class="recommendations-header u-vr5x">
            <div class="tier">
                <a href="" class="u-displayBlock">
                    <h2 class="txt txt_h1 m-txt_tight m-txt_colorPrimary m-txt_alignCenter">
                        "Hasil Pencarian Adopsi Kucing Kota <?php echo $_POST['search'] ;?>"
                    </h2>
                </a>
                <p class="txt m-txt_bold m-txt_colorPrimaryS1 m-txt_alignCenter u-vr4x"></p>
            </div>
        </div><br>
        <div class="recommendations-body">
            <div class="recommendations-body-inner">
                <div class="grid grid_gutterLg m-grid_stretch">
                    
               
			
				<?php
				$result = $link->query("SELECT * from kucing a, users b where a.id_owner=id_user and kota='$_POST[search]' and status='aktif'");
			  while($row = $result->fetch_array(MYSQLI_ASSOC)){
				echo '
					 <div class="col-md-3 grid-col_1/4 grid-col_1/3@minMd grid-col_1/4@minLg grid-col_1/5@minXl" >
      
						<img src='.$row['foto'].' width="100%" height="320px">
				
                <div class="petCard-body">
                    <div class="petCard-body-details">
                        <div class="petCard-body-details-hdg">
						<a href="detail_kucing-'.$row['id_kucing'].'.php">
                            <h1 style="font-size:24px;">'.$row['nama'].'</h1>
							<p style="font-size:14px;">'.$row['kota'].'</p>
                         </a>  
                            
                        </div>
                        
						</div>
					</div>
				</div>
				
					';
			  }
				?>
				
                </div>
            </div>
        </div>
  