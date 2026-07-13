<?php
// Array of validation rules for form fields
$validates = [

    // Username: must start with capital letter, 3-8 lowercase letters
    'username' => [
        'filter'      => FILTER_VALIDATE_REGEXP,
        'my_options'  => ['options' => ['regexp' => '/^[A-Z][a-z]{3,8}$/']],
        'error'       => 'Enter valid username (start with capital, 3-8 letters)'
    ],

    // Password: 6-20 chars, lowercase letters and numbers only
    'password' => [
        'filter'      => FILTER_VALIDATE_REGEXP,
        'my_options'  => ['options' => ['regexp' => '/^[a-z0-9]{6,20}$/']],
        'error'       => 'Enter valid password (6-20 chars, lowercase + numbers)'
    ],

    // Email: standard email format validation
    'email' => [
        'filter'      => FILTER_VALIDATE_EMAIL,
        'error'       => 'Enter valid email'
    ],

    // Phone: 10-20 digits with optional +, spaces, dashes, parentheses
    'phone' => [
        'filter'      => FILTER_VALIDATE_REGEXP,
        'my_options'  => ['options' => ['regexp' => '/^\+?[0-9\s\-\(\)]{10,20}$/']],
        'error'       => 'Enter valid phone number'
    ],

    // Facebook: must be a valid URL
    'facebook' => [
        'filter'      => FILTER_VALIDATE_URL,
        'error'       => 'Enter valid Facebook URL'
    ],

    // Twitter: must be a valid URL
    'twitter' => [
        'filter'      => FILTER_VALIDATE_URL,
        'error'       => 'Enter valid Twitter URL'
    ],

    // Instagram: must be a valid URL
    'instagram' => [
        'filter'      => FILTER_VALIDATE_URL,
        'error'       => 'Enter valid Instagram URL'
    ],

];
