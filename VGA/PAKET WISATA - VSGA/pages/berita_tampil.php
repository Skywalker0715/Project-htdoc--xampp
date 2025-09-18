<?php
include "../koneksi.php";
?>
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
	  .isi{
		width:80%;
		text-align:justify;
		font-family:verdana;
		font-size:12px;
	  }
	  i{ font-size:11px;}
	</style>
</head>
<body>
<div id="label-page"><h3>Berita</h3></div>
<div id="content">


	<FORM CLASS="form-inline" METHOD="POST">
	</FORM>
	</p>
	<table id="tabel-tampil" class="table table-bordered table-sm">
		
		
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
				$sql = "SELECT * FROM tbberita WHERE id_berita LIKE '%$pencarian%'
						OR no_berita LIKE '%$pencarian%'
						OR tgl LIKE '%$pencarian%'";
				
				$query = $sql;
				$queryJml = $sql;	
						
			}
			else {
				$query = "SELECT * FROM tbberita ORDER BY id_berita Desc LIMIT $posisi, $batas";
				$queryJml = "SELECT * FROM tbberita";
				$no = $posisi * 1;
			}			
		}
		else {
			$query = "SELECT * FROM tbberita ORDER BY id_berita Desc LIMIT $posisi, $batas";
			$queryJml = "SELECT * FROM tbberita";
			$no = $posisi * 1;
		}
		
		//$sql="SELECT * FROM tbberita ORDER BY iduser DESC";
		$q_tampil_berita = mysqli_query($db, $query);
		if(mysqli_num_rows($q_tampil_berita)>0)
		{
		
			while($r_tampil_berita=mysqli_fetch_array($q_tampil_berita)){
				
		?><div class="isi">
		Tanggal : <?php echo $r_tampil_berita['tgl']; ?>
			
			<br><b><?php echo $r_tampil_berita['nama_berita']; ?>.</b>
            <?php echo $r_tampil_berita['isi_berita']; ?>
			
			<p><i>Published By. <?php echo $r_tampil_berita['nama_admin']; ?></i></p><hr></div>
			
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
						echo "<a href=\"?p=berita&hal=$i\">$i</a>";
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