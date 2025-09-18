<?php
include "koneksi.php";

$username = $_POST["username"];
$password = $_POST["password"];

// Prevent SQL Injection with prepared statement
$sql = "SELECT * FROM user WHERE username=? AND password=?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "ss", $username, $password);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    session_start();
    $_SESSION['username'] = $username;
    $_SESSION['status'] = "login";

    if ($username == 'admin' && $password == 'admin') {
        echo "<script>alert('Login Success, Welcome Admin !');</script>";
        header('Location: http://localhost/VGA/project/admin/index.php');
    } else {
        echo "<script>alert('Anda Berhasil Login, Selamat datang $username');</script>";
        header('Location: http://localhost/VGA/project/user/index.php');
    }
    exit();
} else {
    echo "<script>alert('It Seems That Your Username or Password Is Incorrect');</script>";
    header('Location: http://localhost/VGA/project/login.php');
}
?>
