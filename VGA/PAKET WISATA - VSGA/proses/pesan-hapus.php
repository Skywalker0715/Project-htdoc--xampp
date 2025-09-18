<?php
include'../koneksi.php';
$id_pesan=$_GET['id'];
// menghapus data
mysqli_query($db,
	"DELETE FROM tbpesan
	WHERE id_pesan='$id_pesan'"
);

header("location:../index.php?p=pesan");
?>