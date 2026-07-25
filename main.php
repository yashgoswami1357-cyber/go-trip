<?php
// Simple router: map friendly routes to existing files and redirect.
$routes = [
    'home' => 'index.php',
    'about' => 'about.php',
    'booking' => 'booking.php',
    'contact' => 'ContactUs.php',
    'package' => 'package.php',
    'login' => 'login.php',
    'registration' => 'registration.php'
];

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

if (isset($_GET['page'])) {
    // If requested page exists in routes, redirect to the actual file.
    if (array_key_exists($page, $routes)) {
        header('Location: ' . $routes[$page]);
        exit;
    }

    // Unknown route: show 404 message
    http_response_code(404);
    ?><!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <title>404 - Page not found</title>
        <meta name="viewport" content="width=device-width,initial-scale=1">
    </head>
    <body>
    <h1>404 - Page not found</h1>
    <p>The page '<?php echo htmlspecialchars($page, ENT_QUOTES); ?>' was not found.</p>
    <p><a href="main.php">Return to main</a></p>
    </body>
    </html>
    <?php
    exit;
}

// No page param: show a small navigation menu listing routes.
?><!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Main Router</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        body{font-family:Arial,Helvetica,sans-serif;padding:20px}
        nav a{display:inline-block;margin:6px 12px;padding:8px 12px;background:#007acc;color:#fff;text-decoration:none;border-radius:4px}
        nav a:hover{opacity:0.9}
        table{margin-top:16px;border-collapse:collapse}
        td,th{padding:6px 10px;border:1px solid #ddd}
    </style>
</head>
<body>
<h1>Main Router</h1>
<p>Click a link to open the corresponding page (the router will redirect).</p>
<nav>
    <?php foreach ($routes as $key => $file): ?>
        <a href="main.php?page=<?php echo urlencode($key); ?>"><?php echo htmlspecialchars(ucfirst($key)); ?></a>
    <?php endforeach; ?>
</nav>

<h2>Routes</h2>
<table>
    <thead><tr><th>Route</th><th>File</th></tr></thead>
    <tbody>
    <?php foreach ($routes as $key => $file): ?>
        <tr><td><?php echo htmlspecialchars($key); ?></td><td><?php echo htmlspecialchars($file); ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
