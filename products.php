<?php
// Start session to check login status
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chronos Elite - Collection</title>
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

        .page-header {
            padding: 4rem 0 2rem 0;
            text-align: center;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--camel);
            letter-spacing: 4px;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }

        .page-header .subtitle {
            font-family: 'Great Vibes', cursive;
            font-size: 1.8rem;
            color: var(--calm-gold);
        }

        .page-header p {
            font-size: 1.2rem;
            color: var(--text-medium);
            font-weight: 300;
            letter-spacing: 1px;
            font-style: italic;
        }

        .header-line {
            width: 60px;
            height: 2px;
            background: var(--calm-gold);
            margin: 1.5rem auto;
            border: none;
        }

        .product-card {
            border: 1px solid var(--border-light);
            background-color: var(--bg-white);
            border-radius: 0;
            padding: 1.2rem;
            margin-bottom: 2.5rem;
            transition: all 0.3s ease;
        }

        .product-card:hover {
            border-color: var(--calm-gold);
            box-shadow: 0 8px 25px rgba(196, 149, 106, 0.1);
            transform: translateY(-5px);
        }

        .product-image-wrapper {
            position: relative;
            width: 100%;
            height: 300px;
            overflow: hidden;
            background: linear-gradient(135deg, #F0EBE6 0%, #E8E2DB 100%);
            border: 1px solid var(--border-light);
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image-wrapper img {
            transform: scale(1.05);
        }

        .image-placeholder {
            text-align: center;
            color: var(--calm-gold);
        }

        .image-placeholder .placeholder-icon {
            font-size: 3rem;
            margin-bottom: 0.5rem;
            opacity: 0.6;
        }

        .image-placeholder .placeholder-text {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            opacity: 0.7;
        }

        .product-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            color: var(--camel);
            margin-bottom: 0.4rem;
            letter-spacing: 1px;
        }

        .product-desc {
            font-size: 1rem;
            color: var(--text-medium);
            margin-bottom: 0.8rem;
            font-style: italic;
        }

        .product-price {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            color: var(--calm-gold);
            margin-bottom: 1rem;
            letter-spacing: 1px;
        }

        .product-price::before {
            content: '$';
            font-size: 0.9rem;
            vertical-align: super;
        }

        .btn-add-cart {
            background-color: var(--camel);
            color: var(--bg-white);
            font-family: 'Playfair Display', serif;
            font-size: 0.85rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 10px 0;
            border: 1px solid var(--camel);
            border-radius: 0;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-add-cart:hover {
            background-color: transparent;
            color: var(--camel);
        }

        .login-prompt {
            text-align: center;
            padding: 3rem 0;
            margin-top: 2rem;
        }

        .login-prompt p {
            font-size: 1.1rem;
            color: var(--text-medium);
            font-style: italic;
        }

        .login-prompt a {
            color: var(--camel);
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px solid var(--camel);
            transition: all 0.3s;
        }

        .login-prompt a:hover {
            color: var(--hover-gold);
            border-color: var(--hover-gold);
        }

        .btn-logout {
            background-color: var(--camel);
            color: var(--bg-white);
            font-family: 'Playfair Display', serif;
            font-size: 0.9rem;
            letter-spacing: 2px;
            padding: 12px 40px;
            border: 1px solid var(--camel);
            border-radius: 0;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background-color: transparent;
            color: var(--camel);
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
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link" href="products.php">Collection</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="account.php">Account</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">

        <!-- Page header -->
        <div class="page-header">
            <h1>Our Collection</h1>
            <div class="subtitle">Classy. Feminine.</div>
            <p>Browse our exclusive feminine timepieces</p>
            <hr class="header-line">
        </div>

        <?php
        // Product catalog data
        $products = [
            'Rose Petal Square' => [
                'price' => '149',
                'img'   => './img/rose.jpeg',
                'desc'  => 'Elegant square dial with stone detailing'
            ],
            'Blush Pearl Classic' => [
                'price' => '189',
                'img'   => './img/blush.jpeg',
                'desc'  => 'Classic white dial with rose gold finish'
            ],
            'Amber Heritage' => [
                'price' => '229',
                'img'   => './img/amber1.jpeg',
                'desc'  => 'Limited edition with amber crystal accents'
            ],
            'Midnight Rose' => [
                'price' => '179',
                'img'   => './img/amber.jpeg',
                'desc'  => 'Slim metal strap with rose gold case'
            ],
            'Golden Muse' => [
                'price' => '199',
                'img'   => './img/golgen.jpeg',
                'desc'  => 'Minimalist gold-tone with delicate chain'
            ],
            'Burgundy Charm' => [
                'price' => '169',
                'img'   => './img/burgundy.jpeg',
                'desc'  => 'Maroon leather strap with gold case'
            ]
        ];
        ?>

        <!-- Product grid -->
        <div class="row">
            <?php foreach($products as $product => $values): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="product-card">
                        <div class="product-image-wrapper">
                            <?php if (file_exists($values['img'])): ?>
                                <!-- Show product image if file exists -->
                                <img src="<?= htmlspecialchars($values['img']) ?>" 
                                     alt="<?= htmlspecialchars($product) ?>">
                            <?php else: ?>
                                <!-- Show placeholder if image is missing -->
                                <div class="image-placeholder">
                                    <div class="placeholder-icon">&#128141;</div>
                                    <div class="placeholder-text"><?= htmlspecialchars($product) ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="text-center">
                            <h5 class="product-title"><?= htmlspecialchars($product) ?></h5>
                            <p class="product-desc"><?= htmlspecialchars($values['desc']) ?></p>
                            <p class="product-price"><?= htmlspecialchars($values['price']) ?></p>
                            <a href="#" class="btn btn-add-cart">Add to Cart</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Login/logout prompt -->
        <div class="login-prompt">
            <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                <!-- Show logout button for logged-in users -->
                <a href="logout.php" class="btn btn-logout">Logout</a>
            <?php else: ?>
                <!-- Show login prompt for guests -->
                <p>Please <a href="account.php">login</a> to make purchases.</p>
            <?php endif; ?>
        </div>

    </div>

</body>
</html>
