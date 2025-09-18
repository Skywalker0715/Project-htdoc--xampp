<?php include 'includes/header.php'; ?>
<?php include 'includes/koneksi.php'; ?>
<link rel="stylesheet" href="css/styles.css">


<!-- Bagian About Us -->
<div id="about" class="container section mt-5">
    <h2 text-align="Center">About Us</h2>
    <div class="row mt-5">
        <div class="col-md-9">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card book-card">
                        <img src="images/si.jpg" class="card-img-top" alt="Book 1">
                        <div class="card-body">
                            <h5 class="card-title">Novel Bestseller</h5>
                            <p class="card-text">Novel bestseller terbaru dengan cerita yang memikat dan karakter yang mendalam.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card book-card">
                        <img src="images/teras.jpg" class="card-img-top" alt="Book 2">
                        <div class="card-body">
                            <h5 class="card-title">Buku Pengembangan Diri</h5>
                            <p class="card-text">Buku pengembangan diri terlaris yang membantu Anda mencapai potensi maksimal.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card book-card">
                        <img src="images/bis.jpg" class="card-img-top" alt="Book 3">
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
                <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/0QwcIkXNhZY?si=ivS8LW4sFgXpHBST" allowfullscreen></iframe>
            </div>
            <h4>Paket Buku 2</h4>
            <div class="embed-responsive embed-responsive-16by9">
                <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/EdMFbJm0ciw?si=dU8ym2XRlGEbAZv-"  allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>

<!-- Bagian Contact Us -->
<div id="contact" class="container section mt-5">
    <div class="row">
        <div class="col-md-6">
            <h2 style="text-align: center;">Contact Us</h2>
            <p>Jika Anda memiliki pertanyaan atau membutuhkan bantuan, jangan ragu untuk menghubungi kami:</p>
            <ul>
                <li>Email: support@tokobukuonline.com</li>
                <li>Telepon: +62 812 3456 7890</li>
                <li>Alamat: Jl. Merdeka No. 123, Jakarta, Indonesia</li>
            </ul>
            <p>Kami siap membantu Anda setiap hari Senin - Jumat, pukul 09.00 - 17.00 WIB.</p>
        </div>
        <div class="col-md-6">
            <img src="images/store.jpg" alt="Contact Image" class="img-fluid" width="450cm" height="200cm">
        </div>
    </div>
</div>

<!-- Bagian Comments -->
<div id="comment" class="container section mt-5">
    <h2 text-align="Center">Comments</h2>
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post" action="">
        <div class="form-group">
            <label for="nama">Nama:</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
        </div>
        <div class="form-group">
            <label for="komentar">Komentar:</label>
            <textarea class="form-control" id="komentar" name="komentar" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Kirim</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){
        $('a[href^="#"]').on('click', function(event) {
            var target = $(this.getAttribute('href'));
            if( target.length ) {
                event.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top
                }, 1000);
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
