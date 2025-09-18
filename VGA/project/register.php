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
    <title>Document</title>
</head>
<body>
    <form method="POST" action="newAcc.php">
    <div class="login">
        <div class="login-card">
            <a class="login-signup">Sign Up</a>
            <div class="login-inputBox">
                <input type="text" required="required" name="username">
                <span>Username</span>
            </div>

            <div class="login-inputBox">
                <input type="password" required="required" name="password">
                <span>Password</span>
            </div>

            <div class="login-inputBox">
                <input type="text" required="required" name="email">
                <span>Email</span>
            </div>
            <input type="submit" value="Sign Up" class="login-enter">

        </div>
    </div>
    </form>
    <script src="js/script.js"></script>
</body>
</html>