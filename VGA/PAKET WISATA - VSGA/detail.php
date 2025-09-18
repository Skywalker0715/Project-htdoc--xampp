<html>
<head>
<title>
</title>
<style type="text/css">
body{width:800px; margin-left:100px; font-family:verdana;text-align:justify;}
</style>
</head>
<body width="800px">
<h2 style="font-family:verdana;margin-left:0px;margin-top:50px">INFORMATION</h2>
<p style="font-family:verdana;width:800px;text-align:justify;line-height:30px; font-size:14px;margin-left:0px;border:1px dotted black; padding:15px;">

<?php
include"koneksi.php";
$id_berita = $_GET["id_berita"];
$query = "SELECT * FROM tbberita WHERE id_berita='$id_berita'";
$q_tampil_berita = mysqli_query($db, $query);
while($r_tampil_berita=mysqli_fetch_array($q_tampil_berita)){

   echo "<b> " .$r_tampil_berita['tgl'].", ";  echo $r_tampil_berita['nama_berita']."  : </b>";
   echo $r_tampil_berita["isi_berita"];
 
   echo "<b> Publish By ". $r_tampil_berita["nama_admin"];
   echo"<br>&nbsp;</br><a href='menuutama.php'> Back Home</a>";



    
 } 
 ?>
 </body>
