<?php
include'../koneksi.php';
$id_berita = $_POST['id_berita'];
$nama_berita = $_POST['nama_berita'];
$tgl = $_POST['tgl'];
$isi_berita =$_POST['isi_berita'];


$nama_admin =$_POST['nama_admin'];


	$sql = 
	"INSERT INTO tbberita values ('$id_berita','$nama_berita','$tgl','$isi_berita','$nama_admin')";
	$query = mysqli_query($db, $sql);

	header("location:../index.php?p=berita");

?>