<div id="label-page"><h3><center>Input Data Pesanan</h3></div>
<div id="content">
	<form action="proses/pesan-edit-proses.php" method="post" enctype="multipart/form-data" name="autoSumForm">
	
	<table id="tabel-input">

		<tr>
			<td class="label-formulir">ID Pesan</td>
			<td class="isian-formulir"><input type="text" name="id_pesan" class="isian-formulir isian-formulir-border" size="40"></td>
		</tr>
		<tr>
			<td class="label-formulir">Nama</td>
			<td class="isian-formulir"><input type="text" name="nama" class="isian-formulir isian-formulir-border" size="40"></td>
		</tr>
		<tr>
			<td class="label-formulir">HP</td>
			<td class="isian-formulir"><input type="text" name="hp" class="isian-formulir isian-formulir-border" size="40"></td>
		</tr>
		<tr>
			<td class="label-formulir">Tanggal</td>
			<td class="isian-formulir"><input type="date" name="tgl" class="isian-formulir isian-formulir-border" size="40"></td>
		</tr>

		<tr>
			<td class="label-formulir">Durasi</td>
			<td class="isian-formulir"><input type="text" name="durasi" class="isian-formulir isian-formulir-border" size="40"
			onFocus="startCalc();" onBlur="stopCalc();" /></td>
		</tr>
		<tr>
			<td class="label-formulir">Jumlah</td>
			<td class="isian-formulir"><input type="text" name="jumlah" class="isian-formulir isian-formulir-border" size="40"
			onFocus="startCalc();" onBlur="stopCalc();" /></td>
		</tr>

	
		
		<tr>
			<td class="label-formulir">Penginapan</td>
			<td class="isian-formulir"><input type="checkbox" name="penginapan" class="isian-formulir isian-formulir-border" size="40" value=1000000 	onFocus="startCalc();" onBlur="stopCalc();" />Penginapan Rp.1000.0000</td>
		</tr>

		<tr>
			<td class="label-formulir">Transportasi</td>
			<td class="isian-formulir"><input type="checkbox" name="transportasi" class="isian-formulir isian-formulir-border" size="40" value=1200000 	onFocus="startCalc();" onBlur="stopCalc();" />Transportasi Rp.1.200.0000</td>
		</tr>

		<tr>
			<td class="label-formulir">Makananan</td>
			<td class="isian-formulir"><input type="checkbox" name="makanan" class="isian-formulir isian-formulir-border" size="40" value=500000	onFocus="startCalc();" onBlur="stopCalc();" />Makanan Rp.500.000</td>
		</tr>
		<tr>
			<td class="label-formulir">Harga Paket</td>
			<td class="isian-formulir"><input type="text" name="hargapaket" value="0" readonly> </td>
		</tr>
		<tr>
			<td class="label-formulir">Jumlah Tagihan</td>
			<td class="isian-formulir"><input type="text" name="jumlahtagihan" class="isian-formulir isian-formulir-border" size="40"></td>
		</tr>
		<tr>
			<td class="label-formulir"></td>
			<td class="isian-formulir"><input type="submit" name="simpan" value="Simpan" class="tombol"></td>
		</tr>
	</table>
	</form>
</div>
<script>

function startCalc(){

interval = setInterval("calc()",1);}

function calc(){

one = document.autoSumForm.penginapan.value;

two = document.autoSumForm.transportasi.value;
three = document.autoSumForm.makanan.value;



document.autoSumForm.hargapaket.value = (one * 1) + (two * 1) +(three * 1) ;}

function stopCalc(){

clearInterval(interval);}

</script>
