<?php
include'../koneksi.php';
$id_comment=$_GET['id'];

mysqli_query($db,
	"DELETE FROM tbcomment
	WHERE id_comment='$id_comment'"
);

header("location:../index.php?p=comment");
?>