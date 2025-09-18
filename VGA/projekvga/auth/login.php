<?php
session_start();
include '../includes/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query untuk admin
    $sqlAdmin = "SELECT * FROM users WHERE username='$username' AND role='admin'";
    $resultAdmin = $conn->query($sqlAdmin);

    // Query untuk user
    $sqlUser = "SELECT * FROM users WHERE username='$username' AND role='user'";
    $resultUser = $conn->query($sqlUser);

    // Jika admin
    if ($resultAdmin->num_rows > 0) {
        $row = $resultAdmin->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin'] = $row['id'];
            header("Location: ../admin/dashboard.php");
            exit;
        } else {
            $error = "Password salah";
        }
    } 
    // Jika user
    elseif ($resultUser->num_rows > 0) {
        $row = $resultUser->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['id'];
            header("Location: ../user/index.php");
            exit;
        } else {
            $error = "Password salah";
        }
    } 
    // Jika username tidak ditemukan
    else {
        $error = "Username tidak ditemukan";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Book Lovers - Toko Buku Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e5e5e6;
            margin: 0;
            padding: 0;
            padding-top: 56px;
        }
        .container {
            margin-top: 20px;
        }
        .login-container {
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
        }
        .login-container h2 {
            margin-bottom: 20px;
        }
        .login-container .form-group {
            margin-bottom: 15px;
        }
        .login-container .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .login-container .btn-primary:hover {
            background-color: #0056b3;
        }
        .login-container .register-link {
            display: block;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="login-container">
            <h2>Login Book Lovers</h2>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="post" action="">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
                <a href="daftar.php" class="register-link">Belum memiliki akun? Daftar di sini</a>
            </form>
        </div>
    </div>
</body>
</html>
