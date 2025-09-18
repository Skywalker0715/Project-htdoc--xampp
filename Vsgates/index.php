<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" a href="css/bootstrap.css"/>
	<link rel="stylesheet" href="css/styles.css"/>
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
	<!-- Panggil library CSS di sini, sesuai INSTRUKSI KERJA #2 -->
	<title>Memphis Fried Chicken</title>
</head>
<body>
    <?php
     $cabang = array('Cikarang', 'Bekasi', 'Karawang', 'Bogor');
     sort($cabang);		
		
    ?>
	<div class="container border">
	<img src="logo_mfc.JPG" alt="Memphis Fried Chicken" style="width: 100%; max-height: 80vh; object-fit: cover;">	
	<h2>Form Pemesanan</h2>
		<br>
		<form action="index.php" method="post" id="formPerhitungan">
			<div class="row">
				<!-- Dropdown berisi pilihan cabang -->
				<div class="col-md-6">
					<label for="cabang">Cabang</label>
					<select name="cabang" id="cabang" class="form-control">
						<?php
							foreach ($cabang as $branch)  {
								echo "<option value='$branch'>$branch</option>";
							}
						?>
					</select>
				</div>
			</div>

			<div class="row">
				<!-- Masukkan teks untuk jumlah dada ayam di sini, sesuai INSTRUKSI KERJA #1c -->
				<div class="col-md-6">
					<label for="dada">Jumlah Dada Ayam</label>
					<input type="number" name="dada" id="dada" class="form-control" size="10">
				</div>

			</div>

			<div class="row">
				<!-- Masukkan teks untuk jumlah paha ayam di sini, sesuai INSTRUKSI KERJA #1c -->
				<div class="col-md-6">
					<label for="paha">Jumlah Paha Ayam</label>
					<input type="number" name="paha" id="paha" class="form-control" size="10">
				</div>

			</div>

			<div class="row">
				<!-- Masukkan teks untuk jumlah nasi di sini, sesuai INSTRUKSI KERJA #1c -->
				<div class="col-md-6">
					<label for="nasi">Jumlah Nasi</label>
					<input type="number" name="nasi" id="nasi" class="form-control" size="10">
				</div>
			</div>

			<div class="row">
				<!-- Masukkan radio button untuk pilihan teknik menggoreng ayam di sini, sesuai INSTRUKSI KERJA #1d -->
				<div class="col-md-6">
					<label>Teknik Menggoreng</label><br>
					<input type="radio" name="speedfry" value="1" id="speedfry_ya">
					<label for="speedfry_ya">Speed Fry</label><br>
					<input type="radio" name="speedfry" value="0" id="speedfry_tidak" checked>
					<label for="speedfry_tidak">Biasa</label>
				</div>

			</div>

			<div class="row">
                <!-- Masukkan tombol submit di sini, sesuai INSTRUKSI KERJA #1e -->
				<div class="col-md-6">
					<br>
					<input type="submit" href="_blank" name="hitung" value="Hitung Total Harga" class="btn btn-primary" >
				</div>
			</div>
		</form>
	</div>

	<?php

	if(isset($_POST['hitung'])) {

        //mengambil data pesanan dari form
		$dataPesanan = array(
            'cabang' => isset($_POST['cabang']) ? $_POST['cabang'] : '',
			'dada' => isset($_POST['dada']) ? $_POST['dada'] : 0,
			'paha' => isset($_POST['paha']) ? $_POST['paha'] : 0,
			'nasi' => isset($_POST['nasi']) ? $_POST['nasi'] : 0,
			'speedfry' => isset($_POST['speedfry']) ? $_POST['speedfry'] : 0
		);

        //Simpan jumlah masing-masing item yang dipesan dalam variabel-variabel yang telah ditentukan di sini, sesuai INSTRUKSI KERJA #6
		$cabang = isset($_POST['cabang']) ? $_POST['cabang'] : '';
		$jmlDada = isset($_POST['dada']) ? intval($_POST['dada']) : 0;
		$jmlPaha = isset($_POST['paha']) ? intval($_POST['paha']) : 0;
		$jmlNasi = isset($_POST['nasi']) ? intval($_POST['nasi']) : 0;
		$speedFry = isset($_POST['speedfry']) ? filter_var($_POST['speedfry'], FILTER_VALIDATE_BOOLEAN) : false;

        //Simpan cabang yang dipilih dalam variabel yang telah ditentukan di sini, sesuai INSTRUKSI KERJA #7
		$hrgDada = $cabang === "Cikarang" ? 12000 : 11000;
		$hrgPaha = $cabang === "Cikarang" ? 9000 : 8000;
		$hrgNasi = $cabang === "Cikarang" ? 6000 : 5000;

	
        
        //Simpan pilihan cara menggoreng dalam variabel yang telah ditentukan di sini, sesuai INSTRUKSI KERJA #8
		$metodeGoreng = $speedFry ? 'Speed Fry' : 'Biasa';

        //Gunakan pencabangan untuk menentukan harga satuan per item di sini, sesuai INSTRUKSI KERJA #9
		if ($speedFry) {
			$hrgDada += 3000;
			$hrgPaha += 3000;
		}

		
		// Implementasikan fungsi hitung_total_harga_item di sini, sesuai INSTRUKSI KERJA #10 
		function hitung_total_harga_item($jumlah, $harga) {
			return $jumlah * $harga;
		}
		
		// Simpan harga satuan dalam variabel
		  $hrgDadaAkhir = $hrgDada;
          $hrgPahaAkhir = $hrgPaha;
          $hrgNasiAkhir = $hrgNasi;

		// Gunakan fungsi hitung_total_harga_item untuk menghitung total harga masing-masing item di sini, sesuai INSTRUKSI KERJA #11
		$totDada = hitung_total_harga_item($jmlDada, $hrgDadaAkhir);
		$totPaha = hitung_total_harga_item($jmlPaha, $hrgPahaAkhir);
		$totNasi = hitung_total_harga_item($jmlNasi, $hrgNasiAkhir);
		
		// Hitung total harga semua item yang harus dibayar di sini, sesuai INSTRUKSI KERJA #12
		$totalHarga = $totDada + $totPaha + $totNasi;


		// Simpan data pemesanan ke dalam file JSON di sini, sesuai INSTRUKSI KERJA #13
		$dataPesanan['totalHarga'] = $totalHarga;
		$berkas = "data.json";
		$dataJson = json_encode($dataPesanan, JSON_PRETTY_PRINT);
		file_put_contents($berkas, $dataJson);

		//	Menampilkan data pemesanan.
		//  KODE DI BAWAH INI TIDAK PERLU DIMODIFIKASI!!!
		echo "
		<br/>
		<div class='container'>
		<div class='row'>
		<!-- Menampilkan cabang. -->
		<div class='col-lg-5'>Cabang:</div>
		<div class='col-lg-5'>".$cabang." </div>
		</div>
		<div class='row'>
		<!-- Menampilkan apakah teknik speed fry digunakan. -->
		<div class='col-lg-5'>Menggunakan teknik speed fry:</div>
		<div class='col-lg-5'>".($speedFry ? 'Ya' : 'Tidak')."</div>
		</div>
        <br>
		<div class='row'>
		<!-- Menampilkan jumlah dada ayam yang dipesan. -->
		<div class='col-lg-5'>Jumlah Dada Ayam:</div>
		<div class='col-lg-5'>".$jmlDada."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan harga dada ayam per satuan. -->
		<div class='col-lg-5'>Harga Satuan Dada Ayam:</div>
		<div class='col-lg-5'>Rp ".$hrgDada."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan total harga dada ayam. -->
		<div class='col-lg-5'>Total Harga Dada Ayam:</div>
		<div class='col-lg-5'>Rp ".$totDada."</div>
		</div>
        <br>
		<div class='row'>
		<!-- Menampilkan jumlah paha ayam yang dipesan. -->
		<div class='col-lg-5'>Jumlah Paha Ayam:</div>
		<div class='col-lg-5'>".$jmlPaha."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan harga paha ayam per satuan. -->
		<div class='col-lg-5'>Harga Satuan Paha Ayam:</div>
		<div class='col-lg-5'>Rp ".$hrgPaha."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan total harga paha ayam. -->
		<div class='col-lg-5'>Total Harga Paha Ayam:</div>
		<div class='col-lg-5'>Rp ".$totPaha."</div>
		</div>
        <br>
		<!-- Menampilkan jumlah nasi yang dipesan. -->
		<div class='row'>
		<div class='col-lg-5'>Jumlah Nasi:</div>
		<div class='col-lg-5'>".$jmlNasi."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan harga nasi per satuan. -->
		<div class='col-lg-5'>Harga Satuan Nasi:</div>
		<div class='col-lg-5'>Rp ".$hrgNasi."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan total harga nasi. -->
		<div class='col-lg-5'>Total Harga Nasi:</div>
		<div class='col-lg-5'>Rp ".$totNasi."</div>
		</div>
        <br>
		<div class='row'>
		<!-- Menampilkan Total Keseluruhan. -->
		<div class='col-lg-5'>Total Harga Keseluruhan:</div>
		<div class='col-lg-5'>Rp ".$totalHarga." </div>
		</div>
		";
	}
	?>

</body>
</html>