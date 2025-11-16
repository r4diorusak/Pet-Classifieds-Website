<br>
<section class="content">

      <!-- Default box -->
      <div class="card card-solid">
        <div class="card-body"><h1 class="txt txt_h1 u-vr6x"><img src="img/kucing100.png">Manage Kucing</h1>
			 <div class="row col-md-2">
			 <a href='tambah_kucing' type="button" class="btn btn-block bg-gradient-primary"><i class='fa fa-plus'></i><span style='color: white;'> Tambah Kucing<span></a>
			 </div><br>
        <?php

    echo "

		 
        <table id='data_message' class='table table-bordered table-striped'>
           <thead align=center><tr><th width=30px>NO</th><th>Nama Kucing</th><th>Status</th><th>Perintah</th></tr></thead>"; 
    $tampil = $link->query("SELECT * FROM `kucing` WHERE id_owner=$_SESSION[id_user]");
    $no=1;
    while ($r = $tampil->fetch_array(MYSQLI_ASSOC)){
		
       echo "<tr align=center><td align=center>$no</td>
             <td>$r[nama]</td>
			 <td>$r[status]</td>
			 <td>	 
			 <a href='update_kucing-$r[id_kucing].php' ><i class='fa fa-edit'></i><span style='color: green;'> Rubah <span></a> |				
			 <a href='hapus_kucing-$r[id_kucing].php' ><i class='far fa-trash-alt'></i><span style='color: orange;'> Hapus </span></a>
			 </td>						 
             </tr>";
      $no++;
    }
    echo "</table>";
  

?>

	
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->

    </section>
