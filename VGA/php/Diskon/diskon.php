<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Diskon</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>

<div class="container">
    <h2>Kalkulator Diskon</h2>

    <form method="post" action="">
        <label for="total_belanja">Masukkan Total Belanja: </label>
        <input type="number" id="total_belanja" name="total_belanja" required>
        <input type="submit" value="Hitung Diskon">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $total_belanja = $_POST['total_belanja'];

        // Fungsi untuk menghitung diskon berdasarkan total belanja
        function hitungDiskon($total_belanja) {
            if ($total_belanja >= 100000) {
                return 10; // Diskon 10%
            } elseif ($total_belanja >= 50000 && $total_belanja < 100000) {
                return 5; // Diskon 5%
            } else {
                return 0; // Tidak ada diskon
            }
        }

        // Prosedur untuk menghitung total yang harus dibayar setelah diskon
        function hitungTotalBayar($total_belanja) {
            $diskon = hitungDiskon($total_belanja);
            $jumlah_diskon = ($diskon / 100) * $total_belanja;
            $total_bayar = $total_belanja - $jumlah_diskon;

            // Menampilkan hasil perhitungan
            echo "<div class='result'>";
            echo "<h3>Hasil Perhitungan:</h3>";
            echo "Total Belanja: Rp. " . number_format($total_belanja, 0, ',', '.') . "<br>";
            echo "Diskon: " . $diskon . "%<br>";
            echo "Jumlah Diskon: Rp. " . number_format($jumlah_diskon, 0, ',', '.') . "<br>";
            echo "Total yang harus dibayar: Rp. " . number_format($total_bayar, 0, ',', '.') . "<br>";
            echo "</div>";
        }
        hitungTotalBayar($total_belanja);
    }
    ?>
</div>

</body>
</html>
