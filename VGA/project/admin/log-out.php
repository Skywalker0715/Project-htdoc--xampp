<?php
echo '<script language="javascript">';
echo 'alert("Anda Sudah Log-Out ")';
echo '</script>';
session_start();
session_destroy();
header("location:../index.html");
