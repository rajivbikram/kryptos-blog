<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/bootstrap.css">

    <title>Home</title>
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

    <div class="container bg-warning rounded-5">
        <div class="row">
            <div class="col-lg-6 my-auto align-items-center ps-5">
                <h1>Welcome to my Blog</h1>
                <p>Welcome to my Blog</p>
                <input type="text" placeholder="Search Post..." class="form-control">
            </div>
            <div class="col-lg-6">
                <img src="assets/img/Blog post-bro.svg" alt="Home page image" width="80%">
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row">
            <div class="d-flex justify-content-between align-items-center">
                <h4>Latest Posts</h4>
                <a href="blog.php">View All</a>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3">
                <div class="card">
                    <img src="assets/img/Blog post-rafiki.svg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card">
                    <img src="assets/img/Blog post-rafiki.svg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card">
                    <img src="assets/img/Blog post-rafiki.svg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card">
                    <img src="assets/img/Blog post-rafiki.svg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-primary p-5 mt-5">
        <p class="text-center text-light">
            Copyright <?php echo date('Y'); ?> Rajiv Shah
        </p>
    </footer>

    <script src="assets/js/bootstrap.js"></script>
</body>

</html>