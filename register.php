<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/bootstrap.css">

    <title>Register</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">Contact Us</a>
                    </li>
                </ul>
                <a href="login.php" class="btn btn-primary me-2">Login</a>

                <a href="register.php" class="btn btn-success">Register</a>
            </div>
        </div>
    </nav>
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