<div class="tier tier_flush@maxLg m-tier_padTop">
        <div class="card u-vr6x">
            <div class="card-section">
                <div class="profileHdr">
    <h1 class="txt txt_h1 u-vr6x"><img src="img/kucing100.png"> Sign Up</h1>
    
</div>

                                    
   <form method="POST" enctype="multipart/form-data" action="controller/aksi_daftar.php">
                        <div class="js-relatedInputs-countryState">
                            <fieldset id="About_Me_Basic" class="u-vr6x js-aboutMeForm-section js-autosaveIndicator">
                               
									<div class="form-group">										
										<input type="text" class="field-input" name="namatxt" placeholder="Nama Lengkap" required>
									</div>
									
									<div class="form-group">										
										<input type="email" class="field-input" name="emailtxt" placeholder="Email" required>
									</div>
									<div class="form-group">
									<input type="password" class="field-input" name="pass1txt"  placeholder="Password" required>
									</div>
									<div class="form-group">
									<input type="password" class="field-input"  name="pass2txt" placeholder="Ulangi Password" required>
									</div>									
									<div class="form-group">
									<input type="text" class="field-input" name="nohptxt" placeholder="No Handphone" required>
									</div>
									<div class="form-group">
										<label>Jenis Kelamin</label>
										<select class="form-control" name="kelamintxt" required>
										  <option value="">Pilih </option>
										  <option value="laki-laki">Laki-Laki</option>
										  <option value="perempuan">Perempuan</option>
										</select>
									  </div>
									<div class="form-group">										
										<input type="date" class="field-input" name="tanggaltxt" placeholder="Tanggal Lahir" required>
									</div>
									<div class="form-group">
									<input type="text" class="field-input"  name="kotatxt" placeholder="Nama Kota misal Medan, Bandung, Jakarta etc" required>
									</div>
									
									<div class="form-group">
										<label>Alamat</label>
										<textarea class="form-control" rows="3" placeholder="Alamat" name="alamattxt" required></textarea>
									  </div>
									
									<div class="form-group">
										<label>Tipe Akun</label>
										<select class="form-control" name="tipetxt" required>
										  <option value="">Pilih </option>
										  <option value="adopter">Adopter</option>
										  <option value="owner">Owner</option>
										</select>
									  </div>

                            </fieldset>

                            

                            <button type="submit" id="about_you_submit" class="btnx" >Daftar</button>
                        </div>

                        </form>
             

                
            </div>
        </div>
    </div>