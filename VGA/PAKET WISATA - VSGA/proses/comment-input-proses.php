<?php
include'../koneksi.php';
$id_comment = $_POST['id_comment'];
$name = $_POST['name'];
$email = $_POST['email'];
$subject =$_POST['subject'];
$message =$_POST['message'];



	$sql = 
	"INSERT INTO tbcomment values ('$id_comment','$name','$email','$subject','$message')";
	$query = mysqli_query($db, $sql);

	header("location:../menuutama.php");

?>