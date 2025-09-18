<!DOCTYPE html>
<html>
<head>
	<title></title>	
	<script type="text/javascript" src="ckeditor/ckeditor.js"></script>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<?php
	$id_berita=$_GET['id'];
	$q_tampil_berita=mysqli_query($db,"SELECT * FROM tbberita WHERE id_berita='$id_berita'");
	$r_tampil_berita=mysqli_fetch_array($q_tampil_berita);
	
?>
<div id="label-page"><h3><center>Edit Data Berita</h3></div>
<div id="content">
	<form action="proses/berita-edit-proses.php" method="post" enctype="multipart/form-data">
	<table id="tabel-input">
		
		<tr>
			<td class="label-formulir">ID berita</td>
			<td class="isian-formulir"><input type="text" size="40" name="id_berita" value="<?php echo $r_tampil_berita['id_berita']; ?>" readonly="readonly" class="isian-formulir isian-formulir-border warna-formulir-disabled"></td>
		</tr>
		<tr>
			<td class="label-formulir">Nama berita</td>
			<td class="isian-formulir"><input type="text" size="40" name="nama_berita" value="<?php echo $r_tampil_berita['nama_berita']; ?>" class="isian-formulir isian-formulir-border"></td>
		</tr>

		<tr>
			<td class="label-formulir">Tanggal</td>
			<td class="isian-formulir"><input type="date" size="40" name="tgl" value="<?php echo $r_tampil_berita['tgl']; ?>" class="isian-formulir isian-formulir-border"></td>
		</tr>

		<tr>
			<td class="label-formulir">Isi Berita</td>
			<td class="isian-formulir"><textarea cols="55" rows="6" name="isi_berita" class="ckeditor" id="ckeditor"><?php echo $r_tampil_berita['isi_berita']; ?></textarea></td>
		</tr>

		

		<tr>
			<td class="label-formulir">Admin</td>
			<td class="isian-formulir"><select name="nama_admin" value="<?php echo $r_tampil_berita['nama_admin']; ?>" class="isian-formulir isian-formulir-border">

        <option value="BLANK" selected="selected">.....</option>
        <?php
  
        $sql="SELECT * from tbuser order BY iduser";
        $query=mysqli_query($db, $sql) or die ("Query Salah : ".msyql_error());
        while($data= mysqli_fetch_array($query)) {
        echo "<option value = '$data[nama]'> 
        $data[nama] </option>";
        }
        ?>

			</select>


		<tr>
			<td class="label-formulir"></td>
			<td class="isian-formulir"><input type="submit" name="simpan" value="Simpan" id="tombol-simpan"></td>
		</tr>
	</table>
	</form>
</div>