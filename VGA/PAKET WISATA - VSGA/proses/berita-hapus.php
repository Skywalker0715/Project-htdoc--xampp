<?php
include'../koneksi.php';
$id_berita=$_GET['id'];

mysqli_query($db,
	"DELETE FROM tbberita
	WHERE id_berita='$id_berita'"
);

header("location:../index.php?p=berita");
?>