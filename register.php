<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/bootstrap.css">

    <title>Register</title>
</head>

<body>

    <div class="col-4 mx-auto mt-5">
        <h1>Register Page</h1>
        <form action="post">
            <label for="fullname">Fullname</label>
            <input class="form-control" type="text" name="fullname">
            <br>
            <label for="email">Email</label>
            <input class="form-control" type="email" name="email">
            <br>
            <label for="password">Password</label>
            <input class="form-control" type="password" name="password">
            <br>
            <label for="confpassword">Confirm-Password</label>
            <input class="form-control" type="password" name="confpassword">
            <input class="btn btn-primary w-100 mt-4" type="submit" value="Register" name="register">

            <p class="text-center mt-4">Already have an account?
                <a href="login.php">Login</a>
            </p>
        </form>
    </div>

    <script src="assets/js/bootstrap.js"></script>
</body>

</html>