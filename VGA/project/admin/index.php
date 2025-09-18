<?php
include('../koneksi.php');

if ($_POST) {
    $merek = $_POST['merek'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $desc = $_POST['desc'];
    $spec = $_POST['spec'];
    $linkgambar = $_POST['gambar'];

    $sql = "select * from produk where namahp='$nama'";
    $cek = mysqli_query($con, $sql);
    $result = mysqli_fetch_row($cek);

    if (empty($result)) {
        $sqlnew = "insert INTO produk VALUES ('','$merek','$nama','$harga','$desc','$spec','$linkgambar')";
        mysqli_query($con, $sqlnew);
        phpAlert("Data Berhasil Dimasukkan");
        echo "<script>window.Location = 'product.php'</script>";
    } elseif (!empty($result)) {
        phpAlert("Data Sudah Terdapat Di DataBase");
    }
    echo "<script>window.location = 'product.php'</script>";
} ?> ini tetap tapi isi kontenya sepatu <?php
session_start();
if ($_SESSION['status'] === "login") {
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,700;1,700&display=swap" rel="stylesheet">

        <!-- Icons -->
        <script src="https://unpkg.com/feather-icons"></script>

        <!-- Styling -->
        <link rel="stylesheet" href="../css/style.css">

        <title>ShoeStore</title>
    </head>

    <body>
        <!-- Navbar Start -->
        <nav class="navbar">
            <a href="index.php" class="navbar-logo">ShoeStore</a>

            <div class="navbar-nav">
                <a href="#home">Home</a>
                <a href="#about">About Us</a>
                <a href="#product">Product</a>
            </div>

            <div class="navbar-extra">
                <a href="log-out.php" id="navbar-login"><i data-feather="log-out"></i></a>
                <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>
            </div>
        </nav>
        <!-- Navbar End -->

        <!-- Hero Section Start-->
        <section class="hero" id="home">
            <main class="content">
                <h1>Step into <span>Comfort</span>, Step into <span>Style</span></h1>
                <p>Your premier online destination for the latest shoes.</p>
                <a href="#product" class="cta">purnchase Now</a>
            </main>
        </section>
        <!-- Hero Section End-->

        <!-- About Section Start -->
        <section class="about" id="about">
            <h2>About Us</h2>
            <div class="row">
                <div class="aboutimg">
                    <img src="../images/adidas1.jpg" alt="About Us">
                </div>
                <div class="content">
                    <h3>Why Choose <span>ShoeStore</span></h3>
                    <p>ShoeStore stands out as a top choice for several reasons. First, our sleek and user-friendly interface enhances the overall shopping experience. Second, we offer a wide range of cutting-edge footwear that cater to diverse needs. Third, our exceptional customer support ensures prompt assistance. Lastly, ShoeStore's affordable pricing makes it an unbeatable option in the market.</p>
                </div>
            </div>
        </section>
        <!-- About Section End -->

        <!-- Product Section Start -->
        <section id="product" class="product">
            <h2>Product</h2>
            <p>Explore a wide range of high-quality footwear available on ShoeStore, catering to your diverse needs.</p>
            <div class="row">
                <div class="menu-card">
                    <img src="../images/nike.png" alt="Nike" class="menu-card-img">
                    <h3 class="menu-card-title">-Nike-</h3>
                    <a href="product.php?merek=Nike">
                        <p class="menu-card-discover" id="merek" value="Nike">Discover -></p>
                    </a>
                </div>
                <div class="menu-card">
                    <img src="../images/adidas.png" alt="Adidas" class="menu-card-img">
                    <h3 class="menu-card-title">-Adidas-</h3>
                    <a href="product.php?merek=Adidas">
                        <p class="menu-card-discover">Discover -></p>
                    </a>
                </div>
                <div class="menu-card">
                    <img src="../images/puma.png" alt="Puma" class="menu-card-img">
                    <h3 class="menu-card-title">-Puma-</h3>
                    <a href="product.php?merek=Puma">
                        <p class="menu-card-discover">Discover -></p>
                    </a>
                </div>
                <div class="menu-card">
                    <img src="../images/converse.png" alt="Converse" class="menu-card-img">
                    <h3 class="menu-card-title">-Converse-</h3>
                    <a href="product.php?merek=Converse">
                        <p class="menu-card-discover">Discover -></p>
                    </a>
                </div>
                <div class="menu-card">
                    <img src="../images/vans.png" alt="Vans" class="menu-card-img">
                    <h3 class="menu-card-title">-Vans-</h3>
                    <a href="product.php?merek=Vans">
                        <p class="menu-card-discover">Discover -></p>
                    </a>
                </div>
            </div>
        </section>
        <!-- Product Section End -->

        <footer>
            <div class="socials">
                <a href="#"><i data-feather="instagram"></i></a>
                <a href="#"><i data-feather="twitter"></i></a>
                <a href="#"><i data-feather="facebook"></i></a>
            </div>
            <div class="links">
                <a href="#home">Home</a>
                <a href="#about">About Us</a>
                <a href="#product">Product</a>
            </div>
            <div class="credit">
                <p>Created By <a href="">My website</a>. | &copy; 2024</p>
            </div>
        </footer>

        <!-- Icons -->
        <script>
            feather.replace()
        </script>

        <!-- JavaScript -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <script src="../js/script.js"></script>
    </body>

    </html>

<?php
include "../koneksi.php";
?>
<?php
} else {
    echo '<script language="javascript">';
    echo 'alert("Login dulu!")';
    echo '</script>';
}
?>