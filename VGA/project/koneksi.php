<?php
   $hostname = "localhost";
   $uname = "root";
   $pass = "";
   $datbase = "db_sepatu";
   
   $con = mysqli_connect("$hostname","$uname","$pass","$datbase");
   
   if (mysqli_connect_errno()) {
       phpAlert("Failed to connect to MySQL: " . mysqli_connect_error());
       exit();
   }
   
   if (!function_exists('phpAlert')) {
       function phpAlert($msg) {
           echo '<script type="text/javascript">alert("' . $msg . '")</script>';
       }
   }