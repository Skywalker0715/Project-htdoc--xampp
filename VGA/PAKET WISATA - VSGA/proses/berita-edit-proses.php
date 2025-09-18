<?php
include'../koneksi.php';
$id_berita = $_POST['id_berita'];
$nama_berita = $_POST['nama_berita'];
$tgl = $_POST['tgl'];
$isi_berita =$_POST['isi_berita'];


$nama_admin =$_POST['nama_admin'];


	$sql = 
	"UPDATE tbberita SET id_berita='$id_berita',nama_berita='$nama_berita',tgl='$tgl',isi_berita='$isi_berita',nama_admin='$nama_admin'
		WHERE id_berita='$id_berita'";
	$query = mysqli_query($db, $sql);

	header("location:../index.php?p=berita");

?>
