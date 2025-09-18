<?php
session_start();
session_destroy();
echo '<script language="javascript">';
echo 'alert("Anda Sudah Log-out")';
echo '</script>';
header("location:../index.html");
