<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data dari form
    $nim = $_POST["nim"];
    $nama = $_POST["nama"];
    $fakultas = $_POST["fakultas"];

    // Lakukan sesuatu dengan data tersebut, misalnya simpan ke database

    // Contoh tampilan data:
    echo "<h2>Data Mahasiswa</h2>";
    echo "NIM: " . htmlspecialchars($nim) . "<br>";
    echo "Nama: " . htmlspecialchars($nama) . "<br>";
    echo "Fakultas: " . htmlspecialchars($fakultas) . "<br>";

}

?>