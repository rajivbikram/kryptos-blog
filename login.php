<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/bootstrap.css">

    <title>Login</title>
</head>

<body>

    <div class="col-4 mx-auto mt-5">
        <h1>Login Page</h1>
        <form action="post">
            <label for="email">Email</label>
            <input class="form-control" type="email" name="email">
            <br>
            <label for="password">Password</label>
            <input class="form-control" type="password" name="password">
            <br>
            <a href="#">Forget Password?</a>
            <br>
            <input class="btn btn-primary w-100 mt-4" type="submit" value="Login" name="login">

            <p class="text-center mt-4">Don't have an account?
                <a href="register.php">Register</a>
            </p>
        </form>
    </div>

    <script src="assets/js/bootstrap.js"></script>
</body>

</html>