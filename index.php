<?php
include 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweet Personal Web</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --main-pink: #FFB3C6;
            --soft-pink: #ffc2d1;
            --light-pink: #ffdbe6;
            --accent-pink: #FB6F92;
            --dark-pink: #d94f74;
            --text-main: #6d5c63;
            --white-glass: rgba(255,255,255,0.88);
        }

        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            scroll-behavior: smooth;
        }

        body {
            display: flex;
            flex-direction: column;
            font-family: 'Poppins', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(255,255,255,0.35), transparent 30%),
                radial-gradient(circle at bottom right, rgba(251,111,146,0.15), transparent 35%),
                linear-gradient(180deg,
                    var(--main-pink) 0%,
                    var(--soft-pink) 35%,
                    var(--light-pink) 70%,
                    #fff0f5 100%);
            background-attachment: fixed;
            color: var(--text-main);
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            top: -150px;
            left: -120px;
            width: 380px;
            height: 380px;
            background: rgba(255,255,255,0.16);
            border-radius: 50%;
            filter: blur(85px);
            z-index: -1;
        }

        body::after {
            content: "";
            position: fixed;
            bottom: -180px;
            right: -150px;
            width: 420px;
            height: 420px;
            background: rgba(251,111,146,0.14);
            border-radius: 50%;
            filter: blur(100px);
            z-index: -1;
        }

        .container-fluid {
            flex: 1;
            padding-left: 28px;
            padding-right: 28px;
        }

        h1, h2, h3, h4, h5 {
            color: var(--dark-pink);
            font-weight: 700;
        }

        /* HEADER INTRO */
        .intro-title {
            font-size: 2.3rem;
            font-weight: 800;
            color: var(--dark-pink);
        }

        .intro-subtitle {
            font-size: 1.08rem;
            color: #8b5e6b;
            font-weight: 400;
        }

        /* HERO */
        .hero-card {
            border: none;
            border-radius: 34px;
            overflow: hidden;
            background: rgba(255,255,255,0.30);
            backdrop-filter: blur(18px);
            box-shadow: 0 18px 45px rgba(251,111,146,0.18);
        }

        .hero-section {
            min-height: 460px;
            background: linear-gradient(135deg,
                #ffe5ec 0%,
                #ffc2d1 45%,
                #FFB3C6 100%);
            position: relative;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            top: -80px;
            right: -80px;
            width: 260px;
            height: 260px;
            background: rgba(255,255,255,0.18);
            border-radius: 50%;
        }

        .hero-title {
            font-size: 3.4rem;
            font-weight: 800;
            line-height: 1.2;
            color: var(--dark-pink);
        }

        .hero-text {
            font-size: 1.15rem;
            line-height: 1.9;
            color: #7d5d69;
            max-width: 540px;
        }

        .hero-img {
            width: 340px;
            height: 340px;
            object-fit: cover;
            object-position: center 35%;
            border-radius: 50%;
            border: 6px solid white;
            box-shadow: 0 18px 42px rgba(251,111,146,0.22);
            transition: all 0.45s ease;
        }

        .hero-img:hover {
            transform: scale(1.06);
        }

        /* BUTTON */
        .btn-primary {
            background: linear-gradient(135deg, var(--accent-pink), var(--dark-pink));
            border: none;
            border-radius: 18px;
            padding: 14px 34px;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: 0 10px 22px rgba(251,111,146,0.22);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 28px rgba(251,111,146,0.28);
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(90deg,
                #ffdbe6 0%,
                var(--main-pink) 45%,
                var(--accent-pink) 100%);
            border-radius: 22px;
            padding: 14px 22px;
            box-shadow: 0 12px 28px rgba(251,111,146,0.16);
        }

        .navbar-brand,
        .nav-link {
            color: white !important;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .navbar-toggler {
            border: none;
            box-shadow: none !important;
        }

        .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }

        /* DROPDOWN */
        .dropdown-menu {
            border: none;
            border-radius: 18px;
            background: rgba(255,255,255,0.96);
            box-shadow: 0 12px 24px rgba(251,111,146,0.15);
            padding: 10px;
        }

        .dropdown-item {
            color: var(--dark-pink);
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, var(--main-pink), var(--accent-pink));
            color: white;
        }
        /* NAVBAR LINK HOVER PINK BACKGROUND */
.nav-link {
    color: white !important;
    font-weight: 600;
    padding: 10px 18px !important;
    border-radius: 14px;
    transition: all 0.3s ease;
}

.nav-link:hover,
.nav-link:focus {
    background: #FB6F92;
    color: white !important;
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(251,111,146,0.25);
}

/* DROPDOWN ACTIVE */
.nav-item.dropdown:hover .nav-link {
    background: #FB6F92;
    color: white !important;
} 

        /* SIDEBAR */
        .list-group-item {
            border: none;
            margin-bottom: 12px;
            border-radius: 18px !important;
            background: var(--white-glass);
            color: var(--dark-pink);
            font-weight: 600;
            padding: 15px 20px;
            box-shadow: 0 8px 20px rgba(251,111,146,0.08);
            transition: all 0.35s ease;
        }

        .list-group-item:hover {
            background: linear-gradient(135deg, var(--main-pink), var(--accent-pink));
            color: white;
            transform: translateX(6px);
        }

        /* CONTENT CARD */
        .card {
            border: none;
            border-radius: 32px;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(14px);
            box-shadow: 0 16px 40px rgba(251,111,146,0.14);
            transition: all 0.35s ease;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 22px 50px rgba(251,111,146,0.18);
        }

        /* FOOTER */
        .footer-soft {
            background: linear-gradient(90deg,
                #ffd1dc 0%,
                var(--main-pink) 50%,
                var(--accent-pink) 100%);
            color: white;
            font-weight: 500;
            letter-spacing: 0.4px;
            border: none;
            box-shadow: 0 -8px 18px rgba(251,111,146,0.08);
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.6rem;
            }

            .hero-img {
                width: 260px;
                height: 260px;
            }
        }

        @media (max-width: 768px) {
            .container-fluid {
                padding-left: 16px;
                padding-right: 16px;
            }

            .hero-title {
                font-size: 2.2rem;
                text-align: center;
            }

            .hero-text {
                text-align: center;
                margin: auto;
            }

            .hero-img {
                width: 220px;
                height: 220px;
            }

            .intro-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid d-flex flex-column">

    <!-- INTRO -->
    <div class="text-center my-4 py-3">
        <h2 class="intro-title">✨ Welcome to My Personal Journey ✨</h2>
        <p class="intro-subtitle">
            A dreamy, graceful, and unforgettable pink space made with love 💕
        </p>
    </div>

    <!-- HERO -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card hero-card p-0">
                <div class="hero-section">
                    <div class="row align-items-center h-100 p-5">

                        <div class="col-md-6 text-center text-md-start">
                            <h1 class="hero-title">A Beautiful Little Space 💕</h1>

                            <!-- LOGO KECIL PNG -->
<div class="my-3">
    <img src="local/loopy.png" alt="Sweet Logo" style="width:150px; height:auto;">
</div>

                            <p class="hero-text">
                                Welcome to a personal website filled with dreams,
                                memories, elegance, and soft moments.
                            </p>

                            <a href="index.php?page=about" class="btn btn-primary mt-3">
                                Explore More
                            </a>
                        </div>

                        <div class="col-md-6 text-center mt-4 mt-md-0">
                            <img src="local/main.jpeg" alt="Main Photo" class="hero-img" style="object-position: center 70%;">
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- NAVBAR -->
    <div class="row mb-4">
        <div class="col-12">
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid">
                    <a class="navbar-brand" href="index.php">Personal Web</a>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav">

                            <li class="nav-item"><a class="nav-link" href="index.php?page=home">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="index.php?page=about">About Me</a></li>
                            <li class="nav-item"><a class="nav-link" href="index.php?page=contact">Contact Me</a></li>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">My Studies</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="level.php">Level</a></li>
                                    <li><a class="dropdown-item" href="studies.php">Studies</a></li>
                                </ul>
                            </li>

                            <?php if(!isset($_SESSION['login'])) { ?>
                                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                            <?php } else { ?>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                        <?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['role']; ?>)
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                                    </ul>
                                </li>
                            <?php } ?>

                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="row flex-grow-1">

        <!-- SIDEBAR -->
        <div class="col-md-3 mb-4">
            <div class="list-group">
                <a href="index.php?page=home" class="list-group-item">Home</a>
                <a href="index.php?page=about" class="list-group-item">About Me</a>
                <a href="index.php?page=contact" class="list-group-item">Contact Me</a>
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div class="col-md-9">
            <?php
            if($page == 'home') include 'home.php';
            elseif($page == 'about') include 'about.php';
            elseif($page == 'contact') include 'contact.php';
            else echo "<div class='card p-4'><h3>Page Not Found</h3></div>";
            ?>
        </div>

    </div>

    <!-- FOOTER -->
    <div class="row mt-auto pt-4">
        <div class="col-12 px-0">
            <div class="alert footer-soft text-center rounded-0 mb-0 py-4">
                Made with 💗 | Personal Website 2026
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>