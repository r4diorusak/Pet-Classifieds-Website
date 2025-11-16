<?php
 $result_xx = $link->query("SELECT count(id_laporan) as jml FROM report");
 $r1 = $result_xx->fetch_array(MYSQLI_ASSOC);

  $result_xuser = $link->query("SELECT count(id_user) as jml FROM users");
  $r2 = $result_xuser->fetch_array(MYSQLI_ASSOC);
?>

<br>
<section class="content">
<div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3>Manage</h3>

              <p>Halaman</p>
            </div>
            <div class="icon">
              <i class="fa fa-file"></i>
            </div>
            <a href="halaman" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3><?php echo $r1['jml']; ?></h3>

              <p>Report Issue</p>
            </div>
            <div class="icon">
             <i class="fa fa-exclamation"></i>
            </div>
            <a href="issue" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
                <h3><?php echo $r2['jml']; ?></h3>

              <p>User Terdaftar</p>
            </div>
            <div class="icon">
              <i class="fa fa-users"></i>
            </div>
            <a href="m_akun" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3>Pengaturan</h3>

              <p>Akun</p>
            </div>
            <div class="icon">
              <i class="fa fa-wrench"></i>
            </div>
            <a href="akun" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
      </div>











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
