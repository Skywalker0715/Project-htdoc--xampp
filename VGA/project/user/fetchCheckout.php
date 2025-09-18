<?php
// $hostname = "localhost";
// $uname = "root";
// $pass = "";
// $datbase = "project_pbw2";

// session_start();
// $con = mysqli_connect("$hostname", "$uname", "$pass", "$datbase");

include "../koneksi.php";

if (mysqli_connect_errno()) {
    phpAlert("Failed to connect to MySQL: " . mysqli_connect_error());
    exit();
}

$id =  $_SESSION['username'];
$sql = "select * from cart WHERE userid = '$id'";
$carts = mysqli_query($con, $sql);
$hit = mysqli_num_rows($carts);
$response = [];

for ($i = 1; $i <= $hit; $i++) {
    $cart = mysqli_fetch_assoc($carts);
    $sql1 = "select * from produk where produk.id = " . $cart['produkid'];
    $produks = mysqli_query($con, $sql1);
    $produk = mysqli_fetch_assoc($produks);

    $response[$i - 1] =
        [
            'gambar' => $produk['gambar'],
            'namahp' => $produk['namahp'],
            'quantity' => $cart['quantity'],
            'harga' => $produk['harga'],
            'id' => $produk['id'],
            'total' => ''
        ];
}

header('Content-Type: application/json');
echo json_encode($response, JSON_UNESCAPED_UNICODE);
