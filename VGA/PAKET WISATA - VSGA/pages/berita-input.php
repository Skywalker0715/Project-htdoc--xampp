<!DOCTYPE html>
<html>
<head>
	<title></title>	
	<script type="text/javascript" src="ckeditor/ckeditor.js"></script>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div id="label-page"><h3><center>Input Data Berita</h3></div>
<div id="content">
	<form action="proses/berita-input-proses.php" method="post" enctype="multipart/form-data">
	
	<table id="tabel-input">

		<tr>
			<td class="label-formulir">ID berita</td>
			<td class="isian-formulir"><input type="text" name="id_berita" class="isian-formulir isian-formulir-border" size="40"></td>
		</tr>
		<tr>
			<td class="label-formulir">Nama berita</td>
			<td class="isian-formulir"><input type="text" name="nama_berita" class="isian-formulir isian-formulir-border" size="40"></td>
		</tr>
		<tr>
			<td class="label-formulir">Tanggal</td>
			<td class="isian-formulir"><input type="date" name="tgl" class="isian-formulir isian-formulir-border" size="40"></td>
		</tr>

		<tr>
			<td class="label-formulir">Isi Berita</td>
			<td class="isian-formulir"><textarea name="isi_berita"  cols="75" rows="6" class="ckeditor" id="ckeditor"></textarea></td>


		</tr>
		
		<tr>
			<td class="label-formulir">Nama Admin</td>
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