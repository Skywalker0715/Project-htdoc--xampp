<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,700;1,700&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/feather-icons"></script>

    <link rel="stylesheet" href="../css/form.css">
    <title>Phonetify</title>
</head>

<body>
    <nav class="navbar">
        <a href="index.php" class="navbar-logo">Phonetify</a>

        <div class="navbar-nav">
            <a href="index.php#home">Home</a>
            <a href="index.php#about">About Us</a>
            <a href="index.php#product">Product</a>
        </div>

        <div class="navbar-extra">

            <a href="log-out.php" id="navbar-login"><i data-feather="log-out"></i></a>
            <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>
        </div>
    </nav>
    <div class="title">
        <h1>Admin</h1>
    </div>
    <div class="form-container">
        <form action="" method="post">
            <table border="1" cellspacing="5" cellpadding="3" align="center" class="tambah">
                <tr>
                    <td bgcolor="#3181c7" colspan="3" align="center" style="color: white; border-radius: 5">
                        <b>
                            <font face="Calisto MT" size="4">Tambah</font>
                        </b>
                    </td>
                </tr>
                <tr>
                    <td width="33%"><b>Merek</b></td>
                    <td width="2%">
                        <p align="center">:
                    </td>
                    <td width="65%"><select name="merek" id="merek">
                            <option value="nike">Nike</option>
                            <option value="xiaomi">Adidas</option>
                            <option value="puma">puma</option>
                            <option value="converse">converse</option>
                            <option value="vans">Vans</option>
                        </select></td>
                </tr>
                <tr>
                    <td width="33%"><b>Nama Hp</b></td>
                    <td width="2%">
                        <p align="center">:
                    </td>
                    <td width="65%"><input type="text" name="nama" size="36"></td>
                </tr>
                <tr>
                    <td width="33%"><b>Harga</b></td>
                    <td width="2%">
                        <p align="center">:
                    </td>
                    <td width="65%"><input type="text" name="harga" size="36"></td>
                </tr>
                <tr>
                    <td width="33%"><b>Desc</b></td>
                    <td width="2%">
                        <p align="center">:
                    </td>
                    <td width="65%"><input type="text" name="desc" size="36"></td>
                </tr>
                <tr>
                    <td width="33%"><b>Spec</b></td>
                    <td width="2%">
                        <p align="center">:
                    </td>
                    <td width="65%"><textarea name="spec" id="" cols="30" rows="5"></textarea></td>

                </tr>
                <tr>
                    <td width="33%"><b>Gambar</b></td>
                    <td width="2%">
                        <p align="center">:
                    </td>
                    <td width="65%"><textarea name="gambar" id="" cols="30" rows="5"></textarea></td>
                </tr>
                <tr>
                    <td colspan="3" align="center">
                        <input type="submit" value="Save" name="submit">
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <input type="reset" value="Cancel" name="B2">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>

</html>
<?php
include('../koneksi.php');

if ($_POST) {
    $merek = $_POST['merek'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $desc = $_POST['desc'];
    $spec = $_POST['spec'];
    $linkgambar = $_POST['gambar'];

    // Ubah 'namahp' menjadi 'namasepatu'
    $sql = "SELECT * FROM produk WHERE namasepatu='$nama'";
    $cek = mysqli_query($con, $sql);
    $result = mysqli_fetch_row($cek);

    if (empty($result)) {
        // Pastikan urutan kolom sesuai dengan struktur tabel yang baru
        $sqlnew = "INSERT INTO produk (mereksepatu, namasepatu, harga, `desc`, spec, gambar) 
                   VALUES ('$merek', '$nama', '$harga', '$desc', '$spec', '$linkgambar')";
        mysqli_query($con, $sqlnew);
        phpAlert("Data Berhasil Dimasukkan");
    } elseif (!empty($result)) {
        phpAlert("Data Sudah Terdapat Di Database");
    }
    echo "<script>window.location = 'product.php'</script>";
}
?>