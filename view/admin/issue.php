<br>
<section class="content">

      <!-- Default box -->
      <div class="card card-solid">
        <div class="card-body"><h1 class="txt txt_h1 u-vr6x"><i class="fas fa-tools" style="font-size: 40px;"></i> Report Issue</h1>
        <?php

    echo "

		 
        <table id='data_message' class='table table-bordered table-striped'>
           <thead align=center><tr><th width=30px>NO</th><th>Laporan</th><th>Pelapor</th><th>Terlapor</th><th>Perintah</th></tr></thead>"; 
    $tampil = $link->query("SELECT * FROM report");
    $no=1;
    while ($r = $tampil->fetch_array(MYSQLI_ASSOC)){
		 $result_lapor = $link->query("SELECT * FROM users where id_user=$r[id_pelapor]");
		 $lp = $result_lapor->fetch_array(MYSQLI_ASSOC);
		 
		 $result_terlapor = $link->query("SELECT * FROM users where id_user=$r[id_terlapor]");
		 $tp = $result_terlapor->fetch_array(MYSQLI_ASSOC);
       echo "<tr align=center><td align=center>$no</td>
             <td>$r[keterangan] </td>
			  <td>$lp[username] </td>
			  <td>$tp[username] </td>
			 <td align=center>
			 <a href='blokir_user-$tp[id_user].php' ><i class='fas fa-ban'></i><span style='color: green;'> Blokir Terlapor <span></a>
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
