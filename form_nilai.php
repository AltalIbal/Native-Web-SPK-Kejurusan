<?php
$nisn = $_GET['nisn'];
?>
<div class="container">
	<div class="row">
		<div class="col-sm-1"></div>
		<div class="col-sm-10">
			<h3>Masukkan Nilai</h3>
		</div>
		<div class="col-sm-1"></div>
	</div>
	<div class="row">
		<div class="col-sm-1"></div>
		<div class="col-sm-6">
			<form action="index.php?halaman=proses&nisn=<?php echo  $nisn ?>" method="POST">

				<div class="form-grup">
					<label>NIM</label>
					<input type="text" class="form-control" value="<?php echo $nisn ?>" disabled>
					<input type="hidden" class="form-control" value="<?php echo $nisn ?>" name="nisn">
				</div>
				<div class="row">
					<div class="col-sm-6">
						<div class="form-grup">
							<label>Desain Analisis Algoritma</label>
							<input type="text" class="form-control" placeholder="10-100" name="daa" aria-autocomplete="OFF" autofocus required>
						</div>
						<div class="form-grup">
							<label>Otomata Dan Teori Bahasa Formal</label>
							<input type="text" class="form-control" placeholder="10-100" name="otomata" autofocus required>
						</div>
						<div class="form-grup">
							<label>Pemrograman Web</label>
							<input type="text" class="form-control" placeholder="10-100" name="pweb" autofocus required>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="form-grup">
							<label>Jaringan Komunikasi Data</label>
							<input type="text" class="form-control" placeholder="10-100" name="jkd" autofocus required>
						</div>
						<div class="form-grup">
							<label>Pengelolaan Sistem Jaringan Komputer</label>
							<input type="text" class="form-control" placeholder="10-100" name="psjk" autofocus required>
						</div>
						<div class="form-grup">
							<label>Interaksi Manusia Dan Komputer</label>
							<input type="text" class="form-control" placeholder="10-100" name="imk" autofocus required>
						</div>
						<div class="checkbox">
							<label><input type="checkbox" value="y" name="cek">Pastikan Data yang Dimasukkan Sudah Benar</label>
						</div>
						<input type="submit" value="Kirim" class="btn btn-info" style="margin-top:20px">
					</div>
				</div>
			</form>
		</div>
		<br />
		<div class="col-sm-5"></div>
	</div>