<?php
include "../koneksi.php";
session_start();
$productId = $_POST['productId'];
$quantity = $_POST['quantity'];
$userid = $_SESSION['username'];
$action = $_POST['action'];
$response = [];

$ceksql = "SELECT * FROM cart WHERE produkid = '$productId' AND userid = '$userid'";
$old = mysqli_query($con, $ceksql);

if ($old && mysqli_num_rows($old) > 0) {
    $result = mysqli_fetch_assoc($old);
    $quantityold = $result['quantity'];
    $quantitynew = intval($quantityold) + $quantity;


    if ($action == 'plus') {
        $update = "UPDATE cart SET quantity = '$quantitynew' WHERE produkid = '$productId' AND userid = '$userid'";
        mysqli_query($con, $update);
        $response = array(
            'status' => 'success',
            'message' => 'Data added to cart successfully',
            'productId' => $productId,
        );
    } elseif ($action == 'reduce') {
        if ($quantityold > 1) {
            $update = "UPDATE cart SET quantity = '$quantitynew' WHERE produkid = '$productId' AND userid = '$userid'";
            mysqli_query($con, $update);
            $response = array(
                'status' => 'success',
                'message' => 'Data has been reduce',
                'productId' => $productId,
            );
        } else {
            $delete = "DELETE FROM `cart` WHERE produkid = '$productId' AND userid = '$userid'";
            mysqli_query($con, $delete);
            $response = array(
                'status' => 'success',
                'message' => 'Data has been Remove From Cart',
                'productId' => $productId,
            );
        }
    };
} else {
    if ($action != 'reduce') {
        $sql1 = "INSERT INTO cart (id, produkid, quantity, userid) VALUES ('', '$productId', '$quantity', '$userid')";
        mysqli_query($con, $sql1);
        $response = array(
            'status' => 'success',
            'message' => 'Data added to cart successfully',
            'productId' => $productId,
        );
    } else {
        $response = array(
            'status' => 'success',
            'message' => 'No Data Detected In Cart, Cant Reduce',
            'productId' => $productId,
        );
    }
}



// Mengirim respons dalam format JSON
header('Content-Type: application/json');
echo json_encode($response, JSON_UNESCAPED_UNICODE);
