<?php
include "koneksi.php";

@$cek = $_POST['cek'];
$nisn = $_POST['nisn'];
$daa = $_POST['daa'];
$otomata = $_POST['otomata'];
$pweb = $_POST['pweb'];
$jkd = $_POST['jkd'];
$psjk = $_POST['psjk'];
$imk = $_POST['imk'];

//##########################################################################################################
//INI ALGORITMA MADM
//Multiple Attribute Decision Making (MADM) adalah suatu metode dengan 
//mengambil kriteria sebagai dasar pengambilan keputusan, 
//dengan penilaian yang subjektif menyangkut masalah pemilihan, 
//dimana analisis matematis tidak terlalu banyak dan digunakan untuk pemilihan alternatif dalam jumlah sedikit.

if ($cek == 'y') {
	$nilai_n1 = ($daa + $otomata + $pweb);
	$nilai_n2 = ($imk + $jkd + $psjk);

	$nilai_total = $nilai_n1 + $nilai_n2;

	$persen_n1 = (($nilai_n1 / $nilai_total) * 100);
	$persen_n2 = (($nilai_n2 / $nilai_total) * 100);

	if ($nilai_n1 > $nilai_n2) {
		$kata = "Rekomendasi Penjurusan Terbaik : <br> <span><h1><b>KECERDASAN TIRUAN</h1></b></span>";
	} else if ($nilai_n1 < $nilai_n2) {
		$kata = "Rekomendasi Penjurusan Terbaik : <br> <span><h1><b>JARINGAN</h1></b></span>";
	} else {
		$kata = "Anda Dapat Memilih Antara Penjurusan KECERDASAN TIRUAN Atau Penjurusan JARINGAN";
	}

	$tanggal = date('Y-m-d');

	$datanilai = mysqli_query($konek, "SELECT * FROM `nilai` WHERE nisn=$nisn");
	$no = 0;
	while ($new_dtanilai = mysqli_fetch_array($datanilai)) {
		$no++;
		$id_cek = $new_dtanilai['id'];
	}
	if ($no <= 0) {
		mysqli_query($konek, "INSERT INTO `nilai`( `daa`, `pweb`, `otomata`, `jkd`, `psjk`, `imk`, `jurusan`, `tanggal`, `nisn`) 
		VALUES($daa,
			   $pweb,
			   $otomata,
			   $jkd,
			   $psjk,
			   $imk,
			   '$kata',
			   '$tanggal',
			   '$nisn')");
	} else {
		mysqli_query($konek, "UPDATE nilai SET daa=$daa, pweb=$pweb ,otomata=$otomata ,jkd=$jkd, 
		psjk=$psjk, imk=$imk, tanggal='$tanggal' ,jurusan='$kata' WHERE id=$id_cek");
	}
} else {
	echo "<script type='text/javascript'>alert('Centang Dulu Sebelum Lanjut');</script>";
	echo "<meta http-equiv='refresh' content='0; URL=http://localhost/SPK-penentu_jurusan/index.php?halaman=input_nilai&nisn=$nisn'/>";
}
?>
<!--div>
	<p>######################################################################################################</p>
</div-->
<div class="container">
	<div class="col-sm-12"></div>
	<div class="col-sm-12" style="background-color:lightblue;font-size:15pt;text-align:center;">
		<?php echo $kata ?>
	</div>
	<div class="col-sm-4"></div>
</div>
<!-- == -->
<div class="container">
	<div class="col-sm-6">
		<div class="panel panel-info" style="margin-top:10px">
			<div class="panel-heading">Detail Info</div>
			<div class="panel-body">

				<div class="panel panel-info" style="margin-top:20px">
					<div class="panel-heading">Presentase : KECERDASAN TIRUAN</div>
					<div class="panel-body">
						<table>
							<tr>
								<td>Desain Analisis Algoritma</td>
								<td>:<?php echo  $daa; ?></td>
							</tr>
							<tr>
								<td>Otomata Dan Teori Bahasa Formal</td>
								<td>:<?php echo  $otomata; ?></td>
							</tr>
							<tr>
								<td>Pemrograman Web</td>
								<td>:<?php echo  $pweb; ?></td>
							</tr>
							<tr>
								<td>Hasil</td>
								<td>:<?php echo $persen_n1 . "%"; ?></td>
							</tr>
						</table>
					</div>
				</div>

				<!-- IPS -->
				<div class="panel panel-info">
					<div class="panel-heading">Presentase : JARINGAN</div>
					<div class="panel-body">
						<table>
							<tr>
								<td>Jaringan Komunikasi Data</td>
								<td>:<?php echo  $jkd; ?></td>
							</tr>
							<tr>
								<td>Pengelolaan Sistem Jaringan Komputer</td>
								<td>:<?php echo  $psjk; ?></td>
							</tr>
							<tr>
								<td>Interaksi Manusia Dan Komputer</td>
								<td>:<?php echo  $imk; ?></td>
							</tr>
							<tr>
								<td>Hasil</td>
								<td>:<?php echo $persen_n2 . "%"; ?></td>
							</tr>
						</table>
					</div>
				</div>
				<!-- hasil -->
				<div class="panel panel-info">
					<div class="panel-body">
						<?php echo " " . $kata; ?><br />
						<ul>
							<li>Persentase Di Fakultas Teknik:<?php echo $persen_n1 . "%"; ?></li>
							<li>Persentase Di Fakultas Sosial:<?php echo $persen_n2 . "%"; ?></li>
							<li>Selisih Presentase :<?php echo abs($persen_n1 - $persen_n2) . "%"; ?></li>
						</ul>
					</div>
				</div>
				Ada yang salah?..<a href="index.php?halaman=input_nilai&nisn=<?php echo $nisn ?>" class="label label-danger">Masukkan Ulang nilai</a>
			</div>
		</div>
	</div>
	<div class="col-sm-6">
		<div class="panel panel-info" style="margin-top:10px">
			<div class="panel-heading">Grafik</div>
			<div class="panel-body">
				<canvas id="myChart"></canvas>
				<script type="text/javascript">
					var ctx = document.getElementById('myChart').getContext('2d');
					var chart = new Chart(ctx, {
						// The type of chart we want to create
						type: 'bar',

						// The data for our dataset
						data: {
							labels: ["DAA", "Otomata", "P Web", "JKD", "PSJK", "IMK"],
							datasets: [{
								label: "nilai",
								backgroundColor: 'rgb(255, 99, 132)',
								borderColor: 'rgb(255, 99, 132)',
								data: [<?php echo $pweb ?>, <?php echo $otomata ?>, <?php echo $daa ?>,
									<?php echo $jkd ?>, <?php echo $psjk ?>, <?php echo $imk ?>, 0
								],
							}]
						},

						// Configuration options go here
						options: {}
					});
				</script>
				<hr>
				</hr>
				<canvas id="jurusan"></canvas>
				<script type="text/javascript">
					var ctx = document.getElementById('jurusan').getContext('2d');
					var chart = new Chart(ctx, {
						// The type of chart we want to create
						type: 'bar',

						// The data for our dataset
						data: {
							labels: ["KECERDASAN TIRUAN", "JARINGAN"],
							datasets: [{
								label: "Presentase",
								backgroundColor: ['rgb(0, 255, 255)', 'rgb(54, 162, 235)'],
								borderColor: 'rgb(255, 99, 132)',
								data: [<?php echo $persen_n1 ?>, <?php echo $persen_n2; ?>, 100, 0],
							}]
						},

						// Configuration options go here
						options: {}
					});
				</script>
			</div>
		</div>
	</div>
</div>