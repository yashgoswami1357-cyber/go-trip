<?php
// Central routes used by all pages
$routes = [
    'home' => 'index.php',
    'about' => 'about.php',
    'booking' => 'booking.php',
    'contact' => 'ContactUs.php',
    'package' => 'package.php',
    'login' => 'login.php',
    'registration' => 'registration.php',
];

function route($name) {
    global $routes;
    return isset($routes[$name]) ? $routes[$name] : '#';
}
