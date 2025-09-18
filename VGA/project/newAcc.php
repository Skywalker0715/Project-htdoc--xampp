<?php
include "koneksi.php";

// Ambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];

// Validasi input
if (!empty($username) && !empty($password) && !empty($email)) {
    // Masukkan data ke dalam database
    $sql = "INSERT INTO user (username, password, email) VALUES ('$username', '$password', '$email')";
    
    if ($con->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $con->error;
    }
    
    // Tutup koneksi
    $con->close();
} else {
    echo "All fields are required!";
}
?>