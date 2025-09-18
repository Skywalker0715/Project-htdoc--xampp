<?php
include'../koneksi.php';
$id_pesan = $_POST['id_pesan'];
$nama = $_POST['nama'];
$hp = $_POST['hp'];

$tgl = $_POST['tgl'];
$durasi =$_POST['durasi'];
$jumlah=$_POST['jumlah'];
$jenispaket=$_POST['jenispaket'];
$hargapaket =$_POST['hargapaket'];
$jumlahtagihan=$_POST['jumlahtagihan'];


if(isset($_POST['simpan'])){



	$sql = 
	"INSERT INTO tbpesan values ('$id_pesan','$nama','$hp','$tgl','$durasi','$jumlah','$jenispaket',
	'$hargapaket','$jumlahtagihan')";
	$query = mysqli_query($db, $sql);
	
	echo"<script>alert('berhasil disimpan');window.history.go(-1);</script>";
	//header("location:../index.php?p=pesan");
}
else{
echo"<script>alert('gagal')</script>";
}
	
?>