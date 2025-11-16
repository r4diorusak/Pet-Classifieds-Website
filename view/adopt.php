<br>
<section class="content">

      <!-- Default box -->
      <div class="card card-solid">
        <div class="card-body"><h1 class="txt txt_h1 u-vr6x"><img src="img/kucing100.png">Adoption Request List</h1>
        <?php


    echo "

		 
        <table id='data_adopt' class='table table-bordered table-striped'>
           <thead align=center><tr><th width=30px>NO</th><th>Kucing</th><th>Nama</th><th>Owner</th><th>Status</th></tr></thead>"; 
    $tampil = $link->query("SELECT * FROM adopt_request a, kucing b , users c where a.id_kucing=b.id_kucing and b.id_owner=c.id_user and a.id_user=$_SESSION[id_user]");
    $no=1;
    while ($r = $tampil->fetch_array(MYSQLI_ASSOC)){
		$result_peliharaan = $link->query("SELECT * FROM adopt_request a, kucing b where a.id_kucing=b.id_kucing and id_adopsi=$r[id_adopsi]");	
		$pet = $result_peliharaan->fetch_array(MYSQLI_ASSOC);
		
		if ($pet['status']=="teradopsi"){$status="<span class='badge badge-info right'>$pet[status]</span>";}else {$status="";}
		if ($r['status']=='send'){$notif="<span class='right badge badge-info'>Belum Dibaca</span>";}else{$notif="";};
       echo "<tr align=center><td align=center>$no</td>
             <td><a href=detail_kucing-$r[id_kucing].php><img class='img-circle elevation-2' src=$r[foto] width=64px></td> 
			 <td><div class='card-body pt-0'><br>$r[nama] $status</div></td>			 
			 <td align=center>
			 <div class='card-body pt-0'>
			 $r[nama_lengkap]</div>
			 <div>
                  <div class=text>
                    <a href='baca_message-$r[id_adopsi].php' class='btn'>
                      <i class='fas fa-comments'></i> Message
                    </a>
                  
                  </div>
                </div>
			 </td>			 
             <td align=center>
	             <div class='card-body pt-0'>   <br>
					<span class='right badge badge-primary'>$r[status_request]</span>
				</div>
				<div>
                 
                </div>
			 </td></tr>";
      $no++;
    }
    echo "</table>";
  

?>

	
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->

    </section>
