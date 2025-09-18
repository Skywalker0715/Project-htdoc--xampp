<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="bs/bootstrap.min.css" rel="stylesheet">
  <script src="bs/bootstrap.bundle.min.js"></script>
  <style type="text/css">
  .pagination{
      padding:0px; float:left;
    }
	</style>
</head>
<body>
<div id="label-page"><h3>Tampil Comment</h3></div>
<div id="content">
	
	<p id="tombol-tambah-container"><a href="index.php?p=comment-input" class="tombol">


	<FORM CLASS="form-inline" METHOD="POST">
	<div align="right"><form method=post><input type="text" name="pencarian"><input type="submit" name="search" value="search" class="tombol"></form>
	</FORM>
	</p>
	<table id="tabel-tampil" class="table table-bordered table-sm">
		<tr>
			<th id="label-tampil-no">No</td>
			<th>ID</th>
			<th>Name</th>
			<th>Email</th>
			<th>Subject</th>
			<th>Message</th>

			
			
			<th id="label-opsi">Hapus</th>
		</tr>
		

		
		<?php
		$batas = 5;
		extract($_GET);
		if(empty($hal)){
			$posisi = 0;
			$hal = 1;
			$nomor = 1;
		}
		else {
			$posisi = ($hal - 1) * $batas;
			$nomor = $posisi+1;
		}	
		if($_SERVER['REQUEST_METHOD'] == "POST"){
			$pencarian = trim(mysqli_real_escape_string($db, $_POST['pencarian']));
			if($pencarian != ""){
				$sql = "SELECT * FROM tbcomment WHERE id_comment LIKE '%$pencarian%'
						OR name LIKE '%$pencarian%'
						OR subject LIKE '%$pencarian%'";
				
				$query = $sql;
				$queryJml = $sql;	
						
			}
			else {
				$query = "SELECT * FROM tbcomment ORDER BY id_comment Desc LIMIT $posisi, $batas";
				$queryJml = "SELECT * FROM tbcomment";
				$no = $posisi * 1;
			}			
		}
		else {
			$query = "SELECT * FROM tbcomment ORDER BY id_comment Desc LIMIT $posisi, $batas";
			$queryJml = "SELECT * FROM tbcomment";
			$no = $posisi * 1;
		}
		
		//$sql="SELECT * FROM tbcomment ORDER BY iduser DESC";
		$q_tampil_comment = mysqli_query($db, $query);
		if(mysqli_num_rows($q_tampil_comment)>0)
		{
		
			while($r_tampil_comment=mysqli_fetch_array($q_tampil_comment)){
				if(empty($r_tampil_comment['dokumen'])or($r_tampil_comment['dokumen']=='-'))
					$dokumen= "-";
				else
					$dokumen= $r_tampil_comment['dokumen'];	
		?>
		<tr>
			<td><?php echo $nomor; ?></td>
			<td><?php echo $r_tampil_comment['id_comment']; ?></td>
			<td><?php echo $r_tampil_comment['name']; ?></td>

			<td><?php echo $r_tampil_comment['email']; ?></td>
			<td><?php echo $r_tampil_comment['subject']; ?></td>
			<td><?php echo $r_tampil_comment['message']; ?></td>
			
	
			<td>
				<a href="proses/comment-hapus.php?id=<?php echo $r_tampil_comment['id_comment']; ?>" onclick = "return confirm ('Apakah Anda Yakin Akan Menghapus Data Ini?')" class="tombol"><img src="images/a (2).png" width="40px"></a>
				</td>
		</tr>		
		<?php $nomor++; } 
		}
		else {
			echo "<tr><td colspan=6>Data Tidak Ditemukan</td></tr>";
		}?>		
	</table>
	<?php
	if(isset($_POST['pencarian'])){
	if($_POST['pencarian']!=''){
		echo "<div style=\"float:left;\">";
		$jml = mysqli_num_rows(mysqli_query($db, $queryJml));
		echo "Data Hasil Pencarian: <b>$jml</b>";
		echo "</div>";
	}
	}
	else{ ?>
		<div style="float: left;">		
		<?php
			$jml = mysqli_num_rows(mysqli_query($db, $queryJml));
			echo "Jumlah Data : <b>$jml</b> | page :";
		?>			
		</div>		
		<div class="pagination">		
				<?php
				$jml_hal = ceil($jml/$batas);
				for($i=1; $i<=$jml_hal; $i++){
					if($i != $hal){
						echo "<a href=\"?p=comment&hal=$i\">$i</a>";
					}
					else {
						echo "<a class=\"active\">$i</a>";
					}
				}
				?>
		</div>
	<?php
	}
	?>
</div>