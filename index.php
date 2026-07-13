<?php
// Start session to check login status
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chronos Elite - Feminine Watches</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Great+Vibes&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-white: #F9F9F9;
            --camel: #C4956A;
            --calm-gold: #C5A065;
            --hover-gold: #A38354;
            --text-dark: #4A3B32;
            --text-medium: #6B5A4F;
            --border-light: #E0D8D0;
        }
        body {
            background-color: var(--bg-white);
            font-family: 'Cormorant Garamond', Georgia, serif;
            color: var(--text-dark);
        }
        .navbar-custom {
            background-color: var(--camel) !important;
            padding: 1.2rem 0;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            letter-spacing: 3px;
            color: var(--bg-white) !important;
            text-transform: uppercase;
            margin-left: 0;
            padding-left: 0;
        }
        .navbar-brand span {
            font-family: 'Great Vibes', cursive;
            font-size: 1.8rem;
            color: #FFF8F0;
            text-transform: none;
            letter-spacing: 1px;
        }
        .nav-link {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(249,249,249,0.9) !important;
            margin-left: 1.5rem;
            transition: color 0.3s ease;
        }
        .nav-link:hover, .nav-link.active {
            color: #FFF8F0 !important;
        }
        .hero-section {
            background-image: url('./img/home1.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            min-height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;

        }
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(249, 249, 249, 0.09);
        }

        /* Hero content positioned above overlay */
        .hero-content {
            position: relative;
            z-index: 1;
        }
        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: var(--text-dark);
            letter-spacing: 4px;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }

        .hero-content .subtitle {
            font-family: 'Great Vibes', cursive;
            font-size: 2.5rem;
            color: var(--camel);
            margin-bottom: 1.5rem;
        }
/
        .hero-content p {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            color: black ;
            letter-spacing: 1px;
            margin-bottom: 2.5rem;
            font-weight: 300;
            font-style: italic;
        }

        .btn-gold {
            background-color: var(--camel);
            color: var(--bg-white);
            font-family: 'Playfair Display', serif;
            font-size: 0.95rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            padding: 14px 45px;
            border: 1px solid var(--camel);
            border-radius: 0;
            transition: all 0.3s ease;
        }

        .btn-gold:hover {
            background-color: var(--hover-gold);
            border-color: var(--hover-gold);
            color: var(--bg-white);
            transform: translateY(-2px);
        }

        .alert-logged {
            background-color: var(--camel);
            color: var(--bg-white);
            border: none;
            border-radius: 0;
            padding: 1.2rem 2rem;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }

        .alert-guest {
            background-color: var(--bg-white);
            color: var(--text-medium);
            border: 1px solid var(--border-light);
            border-radius: 0;
            padding: 1.2rem 2rem;
            font-size: 1.1rem;
        }

        .alert-guest a {
            color: var(--camel);
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px solid var(--camel);
            transition: color 0.3s;
        }

        .alert-guest a:hover {
            color: var(--hover-gold);
        }
    </style>
</head>
<body>

    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="index.php">CHRONOS <span>Elite</span></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Collection</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="account.php">Account</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero banner section -->
    <div class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <h1>Timeless Elegance</h1>
            <div class="subtitle">Effortlessly Beautiful</div>
            <p>Small details make the biggest impression. Discover our feminine collection.</p>
            <a href="products.php" class="btn btn-gold btn-lg mt-3">Shop Now</a>
        </div>
    </div>

    <!-- Login status alert section -->
    <div class="container mt-4 mb-5">
        <div class="row">
            <div class="col-md-12">
                <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                    <!-- Show welcome message for logged-in users -->
                    <div class="alert alert-logged">
                        <strong>Welcome back!</strong> You are logged in as 
                        <em><?= htmlspecialchars($_SESSION['email']) ?></em>
                        <a href="logout.php" class="btn btn-sm float-right" style="background-color: var(--calm-gold); color: var(--bg-white); border-radius: 0; font-family: 'Playfair Display', serif;">Logout</a>
                    </div>
                <?php else: ?>
                    <!-- Show login prompt for guests -->
                    <div class="alert alert-guest">
                        You are not logged in. <a href="account.php">Login here</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>
