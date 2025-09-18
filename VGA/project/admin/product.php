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
        <title>Document</title>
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
        <?php

        //koneksi ke db
        include "../koneksi.php";
        if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            exit();
        }

        $id = $_GET['merek'];
        $sql = "SELECT * FROM produk WHERE mereksepatu LIKE '%$id%'";
        $result = mysqli_query($con, $sql);
        $hit = mysqli_num_rows($result);

        // var_dump($sql);
        ?>
        <div class="title">
            <h1><?= $id ?></h1>
        </div>
        <div style="display: flex; justify-content: center; align-items: center;">
            <table>
                <tr>
                    <td style="width: 50%; text-align: center;"><a href="create.php"><i data-feather="plus-square"></i></a></td>
                    <td style="width: 50%; text-align: center;"><a href="delete.php"><i data-feather="trash"></i></a></td>
                </tr>
            </table>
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
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <script>
            feather.replace()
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