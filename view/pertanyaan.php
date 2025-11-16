<?php 
session_start();
$result = $link->query("SELECT * from kucing where id_kucing=$_GET[id]");
$row = $result->fetch_array(MYSQLI_ASSOC);

?>


<br>
<section class="content">
<form name="login" enctype="multipart/form-data" action="controller/aksi_request.php" method="POST">
      <!-- Default box -->
      <div class="card card-solid">
	  <input type="text" name="idtxt" value="<?php echo $_GET['id'];?>" hidden>
        <div class="card-body"><h1 class="txt txt_h1 u-vr6x"><img src="img/kucing100.png"> Request Form</h1>
        <div class="form-group row">
            <label class="col-sm-4 col-form-label">1. Apakah kamu pernah punya Kucing di rumah ?</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="q1txt" placeholder="Jawaban" required>
                  </div>                
        </div>
        <div class="form-group row">
            <label class="col-sm-4 col-form-label">2. Makanan apa yang kamu berikan ?</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="q2txt" placeholder="Jawaban" required> 
                  </div>                
        </div>
		<div class="form-group row">
            <label class="col-sm-4 col-form-label">3. Dimana letak kandang Kucing di rumahmu ?</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="q3txt" placeholder="Jawaban" required>
                  </div>                
        </div>
		<div class="form-group row">
            <label class="col-sm-4 col-form-label">4. Apa alasan kamu untuk mengadopsi kucing ?</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="q4txt" placeholder="Jawaban" required>
                  </div>                
        </div>
		<div class="form-group row">
            <label class="col-sm-4 col-form-label">5. Foto Rumah</label>
                <div class="col-sm-8">
                    <input type="file" accept="image/jpeg" class="form-control" name="gambartxt" required>
                  </div>                
        </div>
		<div class="modal-footer">
              
              <input type="submit" class="btn btn-success" value="Request">
            </div>
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->
</form>
    </section>
