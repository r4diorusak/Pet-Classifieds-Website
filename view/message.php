<br>
<section class="content">

      <!-- Default box -->
      <div class="card card-solid">
        <div class="card-body"><h1 class="txt txt_h1 u-vr6x"><img src="img/kucing100.png">Message</h1>
        <?php

    echo "

		 
        <table id='data_message' class='table table-bordered table-striped'>
           <thead align=center><tr><th width=30px>NO</th><th>Pet Owner</th><th>Kucing</th><th>Pesan</th><th>Tanggal</th><th>Perintah</th></tr></thead>"; 
    $tampil = $link->query("SELECT * FROM `message` WHERE `id_pesan` IN ( SELECT MAX(`id_pesan`) FROM `message` where id_pengirim ='$_SESSION[id_user]' GROUP BY `id_adopsi`)");
    $no=1;
    while ($r = $tampil->fetch_array(MYSQLI_ASSOC)){
		$date = date_create($r['tanggal']);
		
		$result_detail = $link->query("SELECT * FROM `users` where id_user=$r[id_owner]");	
		$row = $result_detail->fetch_array(MYSQLI_ASSOC);
		
		$result_peliharaan = $link->query("SELECT * FROM adopt_request a, kucing b where a.id_kucing=b.id_kucing and id_adopsi=$r[id_adopsi]");	
		$pet = $result_peliharaan->fetch_array(MYSQLI_ASSOC);
		
		if ($r['status']=='send'){$notif="<span class='right badge badge-info'>Belum Dibaca</span>";}else{$notif="";};
		
		if ($pet['status']=="teradopsi"){$status="<span class='badge badge-info right'>$pet[status]</span>";}else {$status="";}
		if ($r['status']=='send'){$notif="<span class='right badge badge-info'>Belum Dibaca</span>";}else{$notif="";};
       echo "<tr align=center><td align=center>$no</td>
             <td>$row[nama_lengkap] $notif</td>
			 <td>$pet[nama] $status</td>
			 <td>$r[pesan]</td>			 
			 <td align=center>".date_format($date,'d F Y g:ia')."</td>		
			 <td align=center>
			 <a href='baca_message-$r[id_adopsi].php' ><i class='fab fa-readme'></i><span style='color: green;'> Baca<span></a> |
			 <a href='' ><i class='far fa-trash-alt'></i><span style='color: orange;'> Hapus </span></a>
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
