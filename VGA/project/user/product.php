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
        <nav class="navbar">
            <a href="index.php" class="navbar-logo">Phonetify</a>

            <div class="navbar-nav">
                <a href="index.php#home">Home</a>
                <a href="index.php#about">About Us</a>
                <a href="index.php#product">Product</a>
            </div>

            <div class="navbar-extra">

                <a href="checkout.php" id="shopping-cart"><i data-feather="shopping-cart"></i></a>
                <a href="log-out.php" id="navbar-login"><i data-feather="log-out"></i></a>
                <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>
            </div>
        </nav>
        <?php

        //koneksi ke db
        include "../koneksi.php";
        if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            exit();
        }

        $id = $_GET['merek'];
        $sql = "select * from produk WHERE merekhp like '$id'";
        $result = mysqli_query($con, $sql);
        $hit = mysqli_num_rows($result);
        // var_dump($sql);
        ?>
        <div class="title">
            <h1><?= $id ?></h1>
        </div>
        <!-- <form action="cart.php" method="post"> -->
        <div class="row">
            <?php
            for ($i = 1; $i <= $hit; $i++) {
                $data = mysqli_fetch_assoc($result);
            ?>
                <div class="card">
                    <div class="card-details">
                        <div class="left-content">
                            <img src="<?= $data["gambar"] ?>" alt="<?= $data["namahp"] ?>" />
                            <p class="text-title">
                                <?= $data["namahp"] ?>
                                <br />
                                <span class="text-date"><?= $data["desc"] ?><br></span>
                                <span class="text-body"><?= $data["spec"] ?></span>
                            </p>
                        </div>
                        <div class="right-content">
                            <p class="harga">$<?= $data["harga"] ?></p>
                            <div class="button-group">
                                <button type="" class="btn-plus" id="payButton" name="item-<?= $data['namahp'] ?>"><i data-feather="shopping-bag"></i></button>
                                <input type="hidden" name="productId" id="id-hidden" class="id-hidden" value="<?= $data['id'] ?>">
                                <button type="" class="btn-reduce" id="reduceButton" name="item-<?= $data['namahp'] ?>"><i data-feather="minus-circle"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <!-- </form> -->
        <script>
            feather.replace()
        </script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            let id = document.querySelectorAll('.id-hidden');
            let btnplus = document.querySelectorAll('.btn-plus');
            let btnreduce = document.querySelectorAll('.btn-reduce');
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
    header("location:../login.php");
}
?>