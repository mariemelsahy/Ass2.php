<?php
// Start session to manage login state
session_start();

// Array to hold validation errors
$errors = [];

// Include validation rules
require 'validate.php';

// Check if user is already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {

    // Handle profile update form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {

        // Check required fields are not empty
        $required_fields = ['username', 'password', 'email', 'phone'];
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                $errors[$field] = "You must fill " . $field;
            }
        }

        // Validate each field using filter rules from validate.php
        foreach ($validates as $validate_name => $validate_value) {
            if (!isset($_POST[$validate_name]) || empty($_POST[$validate_name])) {
                continue;
            }

            $value = filter_input(INPUT_POST, $validate_name, $validate_value['filter'], $validate_value['my_options'] ?? null);

            if ($value === false) {
                $errors[$validate_name] = $validate_value['error'];
            }
        }

        // Get social media URLs from form
        $facebook  = trim($_POST['facebook'] ?? '');
        $twitter   = trim($_POST['twitter'] ?? '');
        $instagram = trim($_POST['instagram'] ?? '');

        // Validate Facebook URL contains facebook.com
        if (!empty($facebook) && !preg_match('/facebook\.com/i', $facebook)) {
            $errors['facebook'] = 'Facebook URL must contain facebook.com';
        }
        // Validate Twitter URL contains twitter.com or x.com
        if (!empty($twitter) && !preg_match('/(twitter\.com|x\.com)/i', $twitter)) {
            $errors['twitter'] = 'Twitter URL must contain twitter.com or x.com';
        }
        // Validate Instagram URL contains instagram.com
        if (!empty($instagram) && !preg_match('/instagram\.com/i', $instagram)) {
            $errors['instagram'] = 'Instagram URL must contain instagram.com';
        }

        // If no errors, save data to session and redirect
        if (empty($errors)) {
            $_SESSION['username']  = $_POST['username'];
            $_SESSION['password']  = $_POST['password'];
            $_SESSION['email']     = $_POST['email'];
            $_SESSION['phone']     = $_POST['phone'];
            $_SESSION['facebook']  = $facebook;
            $_SESSION['twitter']   = $twitter;
            $_SESSION['instagram'] = $instagram;

            header('location:index.php');
            exit();
        }
    }

} else {

    // Handle login form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

        // Get login credentials
        $email    = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Check fields are not empty
        if (empty($email)) {
            $errors['email'] = 'You must fill email';
        }
        if (empty($password)) {
            $errors['password'] = 'You must fill password';
        }

        // Validate email format
        if (!empty($email)) {
            $valid_email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            if ($valid_email === false) {
                $errors['email'] = 'Enter valid email';
            }
        }

        // Validate password format (6-20 chars, lowercase + numbers)
        if (!empty($password)) {
            $valid_password = filter_input(INPUT_POST, 'password', FILTER_VALIDATE_REGEXP, 
                ['options' => ['regexp' => '/^[a-z0-9]{6,20}$/']]);
            if ($valid_password === false) {
                $errors['password'] = 'Enter valid password (6-20 chars)';
            }
        }

        // If no errors, mark user as logged in and redirect
        if (empty($errors)) {
            $_SESSION['logged_in'] = true;
            $_SESSION['email']     = $email;
            $_SESSION['password']  = $password;

            header('location:products.php');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chronos Elite - Account</title>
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
            --error-red: #8B4513;
        }
        body {
            background-color: var(--bg-white);
            font-family: 'Cormorant Garamond', Georgia, serif;
            color: var(--text-dark);
            min-height: 100vh;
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
        .form-card {
            border: 1px solid var(--border-light);
            background-color: var(--bg-white);
            border-radius: 0;
            box-shadow: 0 4px 15px rgba(196, 149, 106, 0.08);
            overflow: hidden;
            margin-top: 3rem;
            margin-bottom: 4rem;
        }
        .card-header-custom {
            background-color: var(--camel);
            padding: 2rem;
            text-align: center;
            border: none;
            border-radius: 0;
        }
        .card-header-custom h3 {
            font-family: 'Playfair Display', serif;
            color: var(--bg-white);
            font-size: 1.6rem;
            letter-spacing: 3px;
            margin: 0;
            text-transform: uppercase;
        }
        .card-body-custom {
            padding: 2.5rem;
        }

        .form-group {
            margin-bottom: 1.8rem;
        }

        .form-label {
            font-family: 'Playfair Display', serif;
            font-size: 0.9rem;
            color: var(--camel);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 0.6rem;
            display: block;
        }

        .form-label .required {
            color: var(--error-red);
        }

        .form-control-custom {
            border: 1px solid var(--border-light);
            background-color: var(--bg-white);
            border-radius: 0;
            padding: 12px 16px;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.1rem;
            color: var(--text-dark);
            transition: all 0.3s ease;
        }
        .form-control-custom:focus {
            border-color: var(--calm-gold);
            background-color: var(--bg-white);
            box-shadow: 0 0 0 3px rgba(197, 160, 101, 0.15);
            outline: none;
        }

        .form-text-custom {
            font-size: 0.95rem;
            color: var(--text-medium);
            margin-top: 0.4rem;
            font-style: italic;
        }
        .divider {
            border: none;
            border-top: 1px solid var(--border-light);
            margin: 2rem 0;
        }

        .section-label {
            font-family: 'Playfair Display', serif;
            color: var(--calm-gold);
            font-size: 0.9rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }
        .btn-primary-custom {
            background-color: var(--camel);
            color: var(--bg-white);
            font-family: 'Playfair Display', serif;
            font-size: 0.9rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            padding: 14px;
            border: 1px solid var(--camel);
            border-radius: 0;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-primary-custom:hover {
            background-color: var(--hover-gold);
            border-color: var(--hover-gold);
            color: var(--bg-white);
            transform: translateY(-2px);
        }
        .btn-logout-custom {
            background-color: var(--camel);
            color: var(--bg-white);
            font-family: 'Playfair Display', serif;
            font-size: 0.9rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            padding: 12px;
            border: 1px solid var(--camel);
            border-radius: 0;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }
        .btn-logout-custom:hover {
            background-color: transparent;
            color: var(--camel);
        }
        .alert-custom {
            background-color: rgba(139, 69, 19, 0.08);
            color: var(--error-red);
            border: 1px solid rgba(139, 69, 19, 0.2);
            border-radius: 0;
            padding: 1rem 1.5rem;
            margin-bottom: 1rem;
            font-size: 1.05rem;
        }

        .demo-text {
            text-align: center;
            color: var(--text-medium);
            font-size: 1rem;
            margin-top: 1.5rem;
            font-style: italic;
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
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Collection</a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link" href="account.php">Account</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <!-- Display validation errors if any -->
                <?php if (!empty($errors)): ?>
                    <?php foreach($errors as $error): ?>
                        <div class="alert alert-custom mt-4"><?= $error ?></div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <div class="card form-card">

                    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>

                        <!-- Profile update form for logged-in users -->
                        <div class="card-header card-header-custom">
                            <h3>Update Profile</h3>
                        </div>
                        <div class="card-body card-body-custom">
                            <form method="POST" action="account.php" novalidate>

                                <!-- Username field -->
                                <div class="form-group">
                                    <label class="form-label" for="username">Username <span class="required">*</span></label>
                                    <input type="text" class="form-control form-control-custom" id="username" name="username" 
                                           value="<?= htmlspecialchars($_SESSION['username'] ?? '') ?>" 
                                           placeholder="Enter your username" required>
                                    <small class="form-text form-text-custom">Start with capital, 3-8 letters</small>
                                </div>

                                <!-- Password field -->
                                <div class="form-group">
                                    <label class="form-label" for="password">Password <span class="required">*</span></label>
                                    <input type="password" class="form-control form-control-custom" id="password" name="password" 
                                           value="<?= htmlspecialchars($_SESSION['password'] ?? '') ?>" 
                                           placeholder="Enter your password" required>
                                    <small class="form-text form-text-custom">6-20 chars, lowercase + numbers</small>
                                </div>

                                <!-- Email field -->
                                <div class="form-group">
                                    <label class="form-label" for="email">Email <span class="required">*</span></label>
                                    <input type="email" class="form-control form-control-custom" id="email" name="email" 
                                           value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>" 
                                           placeholder="Enter your email" required>
                                </div>

                                <!-- Phone field -->
                                <div class="form-group">
                                    <label class="form-label" for="phone">Phone <span class="required">*</span></label>
                                    <input type="tel" class="form-control form-control-custom" id="phone" name="phone" 
                                           value="<?= htmlspecialchars($_SESSION['phone'] ?? '') ?>" 
                                           placeholder="e.g. +1 234 567 8900" required>
                                </div>

                                <hr class="divider">
                                <p class="section-label">Social Media Links (Optional)</p>

                                <!-- Facebook URL field -->
                                <div class="form-group">
                                    <label class="form-label" for="facebook">Facebook URL</label>
                                    <input type="url" class="form-control form-control-custom" id="facebook" name="facebook" 
                                           value="<?= htmlspecialchars($_SESSION['facebook'] ?? '') ?>" 
                                           placeholder="https://facebook.com/yourprofile">
                                </div>

                                <!-- Twitter URL field -->
                                <div class="form-group">
                                    <label class="form-label" for="twitter">Twitter URL</label>
                                    <input type="url" class="form-control form-control-custom" id="twitter" name="twitter" 
                                           value="<?= htmlspecialchars($_SESSION['twitter'] ?? '') ?>" 
                                           placeholder="https://twitter.com/yourprofile">
                                </div>

                                <!-- Instagram URL field -->
                                <div class="form-group">
                                    <label class="form-label" for="instagram">Instagram URL</label>
                                    <input type="url" class="form-control form-control-custom" id="instagram" name="instagram" 
                                           value="<?= htmlspecialchars($_SESSION['instagram'] ?? '') ?>" 
                                           placeholder="https://instagram.com/yourprofile">
                                </div>

                                <button type="submit" name="update_profile" class="btn btn-primary-custom">Update Profile</button>

                            </form>

                            <a href="logout.php" class="btn btn-logout-custom">Logout</a>
                        </div>

                    <?php else: ?>

                        <!-- Login form for guests -->
                        <div class="card-header card-header-custom">
                            <h3>Login</h3>
                        </div>
                        <div class="card-body card-body-custom">
                            <form method="POST" action="account.php" novalidate>

                                <!-- Email field -->
                                <div class="form-group">
                                    <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                                    <input type="email" class="form-control form-control-custom" id="email" name="email" 
                                           placeholder="Enter your email" required>
                                </div>

                                <!-- Password field -->
                                <div class="form-group">
                                    <label class="form-label" for="password">Password <span class="required">*</span></label>
                                    <input type="password" class="form-control form-control-custom" id="password" name="password" 
                                           placeholder="Enter your password" required>
                                </div>

                                <button type="submit" name="login" class="btn btn-primary-custom">Login</button>

                            </form>

                            <!-- Demo credentials hint -->
                            <div class="demo-text">
                                <small>Demo: Any valid email format and password will work.</small>
                            </div>
                        </div>

                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
