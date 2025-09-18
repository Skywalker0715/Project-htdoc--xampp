<!DOCTYPE html>
<html>
<head>
    <title>Form Input Mahasiswa</title>
</head>
<body>
    <h2>Form Input Mahasiswa</h2>
    <form action="proses_input.php" method="post">
        <label for="nim">NIM:</label><br>
        <input type="text" id="nim" name="nim" required><br><br>
        
        <label for="nama">Nama:</label><br>
        <input type="text" id="nama" name="nama" required><br><br>
        
        <label for="fakultas">Fakultas:</label><br>
        <input type="text" id="fakultas" name="fakultas" required><br><br>
        
        <input type="submit" value="Submit">
    </form>
</body>
</html>
