<!--div>
	<p>Fungsi Penjumlahan</p>
</div-->
<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($konek, "SELECT * FROM nilai WHERE id=$id");
$new_data = mysqli_fetch_array($data);
$daa = $new_data['daa'];
$pweb = $new_data['pweb'];
$otomata = $new_data['otomata'];
$jkd = $new_data['jkd'];
$psjk = $new_data['psjk'];
$imk = $new_data['imk'];
$kata = $new_data['jurusan'];
$tanggal = $new_data['tanggal'];
$nisn = $new_data['nisn'];
$nilai_1 = ($daa + $otomata + $pweb);
$nilai_2 = ($imk + $jkd + $psjk);
$nilai_total = $nilai_1 + $nilai_2;
$persen_n1 = (($nilai_1 / $nilai_total) * 100);
$persen_n2 = (($nilai_2 / $nilai_total) * 100);
?>
<div class="container">
	<div class="col-sm-12"></div>
	<div class="col-sm-12" style="background-color:lightblue;font-size:20pt;text-align:center;">
		<?php echo $kata ?>
	</div>
	<div class="col-sm-4"></div>
</div>
<div class="container">
	<div class="col-sm-6">
		Input nilai pada tanggal:<?php echo $tanggal ?>
		<div class="panel panel-info" style="margin-top:10px">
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
				Hasil prediksi untuk anda : <?php echo " " . $kata; ?><br />
				<ul>
					<li>Persentase Di PENJURUSAN KECERDASAN TIRUAN:<?php echo $persen_n1 . "%"; ?></li>
					<li>Persentase Di PENJURUSAN JARINGAN:<?php echo $persen_n2 . "%"; ?></li>
					<li>Selisih Presentase :<?php echo abs($persen_n1 - $persen_n2) . "%"; ?></li>
				</ul>
			</div>
		</div>
		Ada yang salah?..<a href="index.php?halaman=input_nilai&nisn=<?php echo $nisn; ?>" class="label label-danger">Masukkan Ulang nilai</a>
	</div>
	<div class="col-sm-6">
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
					labels: ["KECERDASAN TIURAN", "JARINGAN"],
					datasets: [{
						label: "Perbandingan",
						backgroundColor: ['rgb(0, 255, 255)', 'rgb(54, 162, 235)'],
						borderColor: 'rgb(255, 99, 132)',
						data: [<?php echo $persen_n1 ?>, <?php echo $persen_n2; ?>, 0, 100],
					}]
				},

				// Configuration options go here
				options: {}
			});
		</script>
	</div>
</div>