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



	mysqli_query($db,
	"UPDATE tbpesan
		SET id_pesan='$id_pesan',nama='$nama',hp='$hp',tgl='$tgl',durasi='$durasi',jumlah='$jumlah',jenispaket='$jenispaket',hargapaket='$hargapaket',jumlahtagihan='$jumlahtagihan'
		WHERE id_pesan='$id_pesan'");

	header("location:../index.php?p=pesan");

	

?>
