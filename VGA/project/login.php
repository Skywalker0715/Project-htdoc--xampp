<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,700;1,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/login.css">
    <title>Shoestore</title>
</head>

<body>
    <form method="POST" action="ceklogin.php">
        <div class="login">
            <div class="login-card">
                <a class="login-signup">Login</a>
                <div class="login-inputBox">
                    <input type="text" required="required" name="username">
                    <span>Username</span>
                </div>

                <div class="login-inputBox">
                    <input type="password" required="required" name="password">
                    <span>Password</span>
                </div>

                <input type="submit" value="Login" class="login-enter">

                <p class="signup-link" id="signup-link">No Account? <a href="register.php">Sign Up!</a></p>
            </div>
        </div>
    </form>
    <script src="js/script.js"></script>
</body>

</html>