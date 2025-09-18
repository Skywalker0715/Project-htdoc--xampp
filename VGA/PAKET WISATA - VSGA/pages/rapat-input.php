<div id="label-page"><h3><center>Input Data rapat</h3></div>
<div id="content">
	<form action="proses/rapat-input-proses.php" method="post" enctype="multipart/form-data">
	
	<table id="tabel-input">

		<tr>
			<td class="label-formulir">ID Rapat</td>
			<td class="isian-formulir"><input type="text" name="idrapat" class="isian-formulir isian-formulir-border" size="40"></td>
		</tr>
		<tr>
			<td class="label-formulir">Judul Rapat</td>
			<td class="isian-formulir"><input type="text" name="judul_rapat" class="isian-formulir isian-formulir-border" size="40"></td>
		</tr>
		<tr>
			<td class="label-formulir">Tanggal</td>
			<td class="isian-formulir"><input type="date" name="tgl" class="isian-formulir isian-formulir-border" size="40"></td>
		</tr>

		<tr>
			<td class="label-formulir">Tentang</td>
			<td class="isian-formulir"><input type="text" name="tentang" class="isian-formulir isian-formulir-border" size="40"></td>
		</tr>
		<tr>
			<td class="label-formulir">Tempat</td>
			<td class="isian-formulir"><input type="text" name="tempat" class="isian-formulir isian-formulir-border" size="40"></td>
		</tr>

		<tr>
			<td class="label-formulir">Dokumen</td>
			<td class="isian-formulir"><input type="file" name="dokumen" class="form-control-file" placeholder="Upload File Arsip" required>
			<small>Upload disini</small></td>
		</tr>
		<tr>
			<td class="label-formulir">Nama Admin (Uploader)</td>
			<td class="isian-formulir">
			<select name="nama_admin" id="nama_admin" class="form-control" required>
        <option value="BLANK" selected="selected">.....</option>
        <?php
  
        $sql="SELECT * from tbuser order BY iduser";
        $query=mysqli_query($db, $sql) or die ("Query Salah : ".msyql_error());
        while($data= mysqli_fetch_array($query)) {
        echo "<option value = '$data[nama]'> 
        $data[nama] </option>";
        }
        ?>

			</select></td>
		</tr>

		<tr>
			<td class="label-formulir"></td>
			<td class="isian-formulir"><input type="submit" name="simpan" value="Simpan" class="tombol"></td>
		</tr>
	</table>
	</form>
</div>