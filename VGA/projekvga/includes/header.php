<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MY WEBSITE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Jost:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">MY WEBSITE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="#comment">Comment</a></li>
                <li class="nav-item"><a class="btn btn-login" href="auth/login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="header-section">
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <h1 class="display-4">Book Lovers</h1>
                <p class="lead">Temukan Bacaan Terbaik Pilihan Anda</p>
                <a href="auth/login.php" class="btn btn-primary btn-lg">Jelajahi Koleksi</a>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col-6 mb-3">
                        <img src="images/bestseller.jpg" alt="Buku Bestseller" class="img-fluid rounded">
                        <p class="text-center mt-2">Bestseller</p>
                    </div>
                    <div class="col-6 mb-3">
                        <img src="images/potter.jpg" alt="Buku Fiksi" class="img-fluid rounded">
                        <p class="text-center mt-2">Fiksi Terbaru</p>
                    </div>
                    <div class="col-6">
                        <img src="images/ki.jpg" alt="Buku Non-Fiksi" class="img-fluid rounded">
                        <p class="text-center mt-2">Non-Fiksi Populer</p>
                    </div>
                    <div class="col-6">
                        <img src="images/doraemon.jpg" alt="Buku Anak" class="img-fluid rounded">
                        <p class="text-center mt-2">Buku Anak-anak</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>