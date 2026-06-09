<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanawadee Tithada</title>
    <link href="https://fonts.googleapis.com/css2?family=Rock+Salt&family=Roboto:wght@400;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #FFF2F2;
        margin: 0;
        padding: 0;
    }

    a {
        text-decoration: none;
    }

    .navbar {
        padding: 1rem 2rem;
    }

    .navbar a {
        color: white;
        font-weight: 700;
    }

    .container {
        background-color: #9da8ce;
        border-radius: 15px;
        padding: 15px 30px;
    }

    nav .container {
        background-color: #2D336B;
    }

    footer {
        background-color: #2D336B;
        color: white;
    }

    .fa-solid {
        color: white;
    }

    .navbar-toggler:focus {
        box-shadow: none;
    }

    img {
        width: 70vw;
    }

    footer {
        margin-top: auto;
        background-color: #2D336B;
        color: white;
        text-align: center;
        padding: 1rem;
    }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand text-white" href="index.php">Thanawadee Tithada</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php#performanceSection">Performance</a>
                    </li>
                    <li class="nav-item" hidden>
                        <a class="nav-link text-white" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="cv.php">CV</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="btn-download text-center">
        <a class="btn btn-primary" href="img/resume_thanawadee.jpg" download="resume_thanawadee.jpg">
            ดาวโหลด
        </a>
    </div>
    <br>
    <div class="img-cv text-center">
        <img src="img/resume_thanawadee.jpg">
    </div>

    <footer class="footer text-center py-3 mt-3">
        <p>&copy; 2025 Thanawadee Tithada | All Rights Reserved</p>
    </footer>

    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>

</html>