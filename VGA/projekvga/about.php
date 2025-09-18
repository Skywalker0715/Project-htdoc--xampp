<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Toko Buku Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .book-card {
            height: 100%;
        }
        .book-card img {
            height: 200px;
            object-fit: cover;
        }
        .scroll-to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: none;
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-5">
        <h1 class="text-center mb-5">ABOUT US</h1>
        
        <div class="row">
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card book-card">
                            <img src="images/book1.jpg" class="card-img-top" alt="Book 1">
                            <div class="card-body">
                                <h5 class="card-title">Novel Bestseller</h5>
                                <p class="card-text">Novel bestseller terbaru dengan cerita yang memikat dan karakter yang mendalam.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card book-card">
                            <img src="images/book2.jpg" class="card-img-top" alt="Book 2">
                            <div class="card-body">
                                <h5 class="card-title">Buku Pengembangan Diri</h5>
                                <p class="card-text">Buku pengembangan diri terlaris yang membantu Anda mencapai potensi maksimal.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card book-card">
                            <img src="images/book3.jpg" class="card-img-top" alt="Book 3">
                            <div class="card-body">
                                <h5 class="card-title">Buku Anak-anak</h5>
                                <p class="card-text">Koleksi buku anak-anak terbaik untuk mengembangkan imajinasi dan kreativitas.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <h4>Paket Buku 1</h4>
                <div class="embed-responsive embed-responsive-16by9 mb-4">
                    <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/VIDEO_ID_1" allowfullscreen></iframe>
                </div>
                
                <h4>Paket Buku 2</h4>
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/VIDEO_ID_2" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>

    <button id="scrollToTop" class="btn btn-primary scroll-to-top" title="Go to top">↑</button>

    <script>
        $(document).ready(function(){
            $(window).scroll(function(){
                if ($(this).scrollTop() > 100) {
                    $('#scrollToTop').fadeIn();
                } else {
                    $('#scrollToTop').fadeOut();
                }
            });
            $('#scrollToTop').click(function(){
                $('html, body').animate({scrollTop : 0},800);
                return false;
            });
        });
    </script>
</body>
</html>