<?php
	$id_pesan=$_GET['id'];
	$q_tampil_pesan=mysqli_query($db,"SELECT * FROM tbpesan WHERE id_pesan='$id_pesan'");
	$r_tampil_pesan=mysqli_fetch_array($q_tampil_pesan);
	
?>
		<div id="label-page">
<div id="content">
	<form action="proses/pesan-edit-proses.php" method="post" enctype="multipart/form-data" name="autoSumForm">
	
	<table id="tabel-input">
<tr>
			<td class="label-formulir">ID Pesan</td>
			<td class="isian-formulir"><input type="text" name="id_pesan" class="isian-formulir isian-formulir-border" size="40" value="<?php echo $r_tampil_pesan['id_pesan']; ?>"></td>
		</tr>
		
		<tr>
			<td class="label-formulir">Nama Pemesan</td>
			<td class="isian-formulir"><input type="text" name="nama" class="isian-formulir isian-formulir-border" size="40" value="<?php echo $r_tampil_pesan['nama']; ?>"></td>
		</tr>
		<tr>
			<td class="label-formulir">Nomor Handphone</td>
			<td class="isian-formulir"><input type="text" name="hp" class="isian-formulir isian-formulir-border" size="40" value="<?php echo $r_tampil_pesan['hp']; ?>"></td>
		</tr>
		<tr>
			<td class="label-formulir">Tanggal Pesanan</td>
			<td class="isian-formulir"><input type="date" name="tgl" class="isian-formulir isian-formulir-border" size="40" value="<?php echo $r_tampil_pesan['tgl']; ?>"></td>
		</tr>

<tr>
			<td class="label-formulir"><p>&nbsp;</td>
			<td class="isian-formulir"><p></td>
		</tr>

		<tr>
			<td class="label-formulir" valign="top">Durasi</td>
			<td class="isian-formulir"><input type="text" name="durasi" class="isian-formulir isian-formulir-border" size="40" value="<?php echo $r_tampil_pesan['durasi']; ?>"
			onFocus="startCalc();" onBlur="stopCalc();"  ><div class="a"> (dalam hitungan hari)<p>&nbsp;</p></div></td> <p>
		</tr>
		<tr>
			<td class="label-formulir" valign="top">Jumlah Pesanan</td>
			<td class="isian-formulir"><input type="text" name="jumlah" class="isian-formulir isian-formulir-border" size="40" value="<?php echo $r_tampil_pesan['jumlah']; ?>"
			onFocus="startCalc();" onBlur="stopCalc();" /> <div class="a">(Per - orang)<p>&nbsp;</p></div></td> 
		</tr><p>

	
		
		<tr>
			<td class="label-formulir" valign="top">Jenis Paket</td>
			<td class="isian-formulir"><select name="jenispaket" value="<?php echo $r_tampil_pesan['jenispaket']; ?>" onFocus="startCalc();" onBlur="stopCalc();" />
			<option value=1000000> Penginapan</option>
			<option value=1500000> Middle</option>
			<option value=2000000> Full</option>
			</select>
<div class="a"> <br>&nbsp;</br>Keterangan :<br>
		* Paket Penginapan : Rp. 1.000.000<br>
		* Paket Middle (Penginapan dan Transportasi : Rp. 1.500.000<br>
		* Paket Full (Penginapan Transportasi dan Makanan: Rp. 2.000.000<br><p>&nbsp;</p></div></td>
		</tr>
		


		<tr>
			<td class="label-formulir">Harga Paket</td>
			<td class="isian-formulir"><input type="text" name="hargapaket" value="<?php echo $r_tampil_pesan['hargapaket']; ?>" readonly> </td>
		</tr>
		<tr>
			<td class="label-formulir">Jumlah Tagihan</td>
			<td class="isian-formulir"><input type="text" name="jumlahtagihan" class="isian-formulir isian-formulir-border" size="40" value="<?php echo $r_tampil_pesan['jumlahtagihan']; ?>"></td>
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

one = document.autoSumForm.jenispaket.value;
two = document.autoSumForm.durasi.value;
three = document.autoSumForm.jumlah.value;





document.autoSumForm.hargapaket.value = (one * 1)  ;
document.autoSumForm.jumlahtagihan.value = (one * 1) *((two * 1) * (three * 1)) ;}

function stopCalc(){

clearInterval(interval);}

</script>

</div>
        </div>

      </div>