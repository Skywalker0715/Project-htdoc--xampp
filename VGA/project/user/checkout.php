<?php
session_start();
if ($_SESSION['status'] === "login") {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,700;1,700&display=swap" rel="stylesheet">

        <script src="https://unpkg.com/feather-icons"></script>

        <link rel="stylesheet" href="../css/product.css">
        <title>Phonetify</title>
    </head>

    <body>

        <body>
            <nav class="navbar">
                <a href="index.php" class="navbar-logo">Phonetify</a>

                <div class="navbar-nav">
                    <a href="index.php#home">Home</a>
                    <a href="index.php#about">About Us</a>
                    <a href="index.php#product">Product</a>
                </div>

                <div class="navbar-extra">

                    <a href="#" onclick="goBack()" id="shopping-cart"><i data-feather="arrow-left"></i></a>
                    <a href="log-out.php" id="navbar-login"><i data-feather="log-out"></i></a>
                    <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>
                </div>
            </nav>
            <?php
            include "../koneksi.php";
            if (mysqli_connect_errno()) {
                echo "Failed to connect to MySQL: " . mysqli_connect_error();
                exit();
            }

            $id =  $_SESSION['username'];
            $sql = "select * from cart WHERE userid = '$id'";
            // $sql1 = "select * from produk, cart where produk.id = cart.produkid";
            $carts = mysqli_query($con, $sql);
            // $produks = mysqli_query($con, $sql1);
            $hit = mysqli_num_rows($carts);
            ?>
            <div class="title">
                <h1>Check-Out <?= $id ?></h1>
            </div>
            <div class="row" id="row">
                <?php
                $totalAkhir = 0;
                for ($i = 1; $i <= $hit; $i++) {
                    $datacart = mysqli_fetch_assoc($carts);
                    $sql1 = "select * from produk where produk.id = " . $datacart['produkid'];
                    $produks = mysqli_query($con, $sql1);
                    $dataproduk = mysqli_fetch_assoc($produks);
                ?>
                    <div class="card">
                        <div class="card-details">
                            <div class="left-content">
                                <img src="<?= $dataproduk["gambar"] ?>" alt="<?= $dataproduk["namahp"] ?>" />
                                <p class="text-title">
                                    <?= $dataproduk["namahp"] ?>
                                    <br />
                                    <span class="text-date">Quantity : <?= $datacart["quantity"] ?>x<br></span>
                                </p>
                            </div>
                            <div class="right-content">
                                <p class="harga">$<?= $dataproduk["harga"] ?></p>
                                <div class="button-group">
                                    <button type="" class="btn-plus" id="payButton" name="item-<?= $dataproduk['namahp'] ?>"><i data-feather="shopping-bag"></i></button>
                                    <input type="hidden" name="productId" id="id-hidden" class="id-hidden" value="<?= $dataproduk['id'] ?>">
                                    <button type="" class="btn-reduce" id="reduceButton" name="item-<?= $dataproduk['namahp'] ?>"><i data-feather="minus-circle"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php
                    $totalAkhir += $dataproduk["harga"] * $datacart["quantity"];
                } ?>
                <p class="total">Total Akhir = $<?= $totalAkhir ?></p>
            </div>
            <script>
                feather.replace()
            </script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script>
                feather.replace()

                function attachEventListeners() {
                    let id = document.querySelectorAll('.id-hidden');
                    let btnplus = document.querySelectorAll('.btn-plus');
                    let btnreduce = document.querySelectorAll('.btn-reduce');

                    btnplus.forEach(function(button, index) {
                        button.addEventListener('click', function() {
                            var buttonIndex = Array.from(btnplus).indexOf(button);
                        location.reload();
                        });
                    });

                    btnreduce.forEach(function(button, index) {
                        button.addEventListener('click', function() {
                            var buttonIndex = Array.from(btnreduce).indexOf(button);
                            // Rest of the code for reduce button click event...
                        location.reload();
                        });
                    });
                }

                let id = document.querySelectorAll('.id-hidden');
                let btnplus = document.querySelectorAll('.btn-plus');
                let btnreduce = document.querySelectorAll('.btn-reduce');
                let row = document.getElementById('row');

                btnplus.forEach(function(button, index) {
                    button.addEventListener('click', function() {
                        var buttonIndex = Array.from(btnplus).indexOf(button);
                        console.log("Button index:", buttonIndex);
                        // Data yang ingin dikirim
                        var data = {
                            productId: id[buttonIndex].value, // Contoh ID produk
                            quantity: 1,
                            action: 'plus'
                        };
                        console.log(data);
                        // Kirim data ke halaman cart.php
                        $.ajax({
                            url: 'cart.php',
                            method: 'POST',
                            data: data,
                            dataType: 'json',
                            success: function(response) {
                                // Code untuk menangani respon sukses
                                alert(response['message']);
                                $.ajax({
                                    url: 'fetchCheckout.php',
                                    method: 'GET',
                                    dataType: 'json',
                                    success: function(response) {
                                        // Update the row with initial data fetched from fetchCheckout.php
                                        if (response.length > 0) {
                                            // updateRow(response);
                                            location.reload();
                                        }
                                        console.log(response);
                                    },
                                    error: function(xhr, status, error) {
                                        // Code to handle error
                                        console.log(error);
                                    }
                                });
                            },
                            error: function(xhr, status, error) {
                                // Code untuk menangani error
                                console.log(error);
                            }
                        });
                    });
                });

                btnreduce.forEach(function(button, index) {
                    button.addEventListener('click', function() {
                        var buttonIndex = Array.from(btnreduce).indexOf(button);
                        console.log("Button index:", buttonIndex);
                        // Data yang ingin dikirim
                        var data = {
                            productId: id[buttonIndex].value, // Contoh ID produk
                            quantity: -1,
                            action: 'reduce'
                        };
                        console.log(data);
                        // Kirim data ke halaman cart.php
                        $.ajax({
                            url: 'cart.php',
                            method: 'POST',
                            data: data,
                            dataType: 'json',
                            success: function(response) {
                                // Code untuk menangani respon sukses
                                alert(response['message']);
                                $.ajax({
                                    url: 'fetchCheckout.php',
                                    method: 'GET',
                                    dataType: 'json',
                                    success: function(response) {
                                        // Update the row with new data fetched from fetchCheckout.php
                                        if (response.length > 0) {
                                            // updateRow(response);
                                            location.reload();
                                        }
                                        console.log(response);
                                    },
                                    error: function(xhr, status, error) {
                                        // Code untuk menangani error
                                        console.log(error);
                                    }
                                });
                            },
                            error: function(xhr, status, error) {
                                // Code untuk menangani error
                                console.log(error);
                            }
                        });
                    });
                });
            </script>

            <script src="../js/script.js"></script>
        </body>

    </html>

<?php
} else {
    echo '<script language="javascript">';
    echo 'alert("Login dulu!")';
    echo '</script>';
}
?>