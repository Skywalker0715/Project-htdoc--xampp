<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "toko_buku";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Proses untuk menyimpan komentar
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_comment'])) {
    $nama = $_POST['nama'];
    $komentar = $_POST['comment'];

    $sql = "INSERT INTO comments (nama, comment) VALUES ('$nama', '$komentar')";

    if ($conn->query($sql) === TRUE) {
        $success = "Komentar berhasil dikirim!";
    } else {
        $error = "Terjadi kesalahan: " . $conn->error;
    }
}

// Proses untuk menyimpan data registrasi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', 'user')";

    if ($conn->query($sql) === TRUE) {
        $success = "Registrasi berhasil! Silakan login.";
    } else {
        $error = "Terjadi kesalahan: " . $conn->error;
    }
}

$sql = "SELECT * FROM comments";
$result = $conn->query($sql);
?>