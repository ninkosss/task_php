<?php



$pages = [
    '/' => [
        'title' => 'AGFT — Головна',
        'file' => 'pages/home.php',
        'styles' => ['./css/main.css']
    ],
    '/login' => [
        'title' => 'AGFT — Вхід',
        'file' => 'pages/login.php',
        'styles' => ['https://unpkg.com/@picocss/pico@latest/css/pico.min.css', './css/main.css']
    ],
    '/registration' => [
        'title' => 'AGFT — Реєстрація',
        'file' => 'pages/registration.php',
        'styles' => ['https://unpkg.com/@picocss/pico@latest/css/pico.min.css', './css/main.css']
    ]
];


$navLinks = [
    ['label' => 'Головна', 'href' => '/'],
    ['label' => 'Логін', 'href' => '/login'],
    ['label' => 'Реєстрація', 'href' => '/registration']
];


$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = rtrim($requestUri, '/');
if ($requestUri === '') {
    $requestUri = '/';
}


$currentPage = 'home';
$pageTitle = 'AGFT — Головна';
$pageStyles = ['./css/main.css'];
$contentFile = 'pages/home.php';


if (array_key_exists($requestUri, $pages)) {
    $pageConfig = $pages[$requestUri];
    $pageTitle = $pageConfig['title'];
    $contentFile = $pageConfig['file'];
    $pageStyles = $pageConfig['styles'];

    
    if ($requestUri === '/') $currentPage = 'home';
    elseif ($requestUri === '/login') $currentPage = 'login';
    elseif ($requestUri === '/registration') $currentPage = 'registration';
} else {
    
    http_response_code(404);
    $pageTitle = 'AGFT — Сторінку не знайдено';
    $contentFile = 'pages/404.php';
    $pageStyles = ['./css/main.css'];
    $currentPage = '404';
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <?php foreach ($pageStyles as $style): ?>
        <link rel="stylesheet" href="<?php echo htmlspecialchars($style, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endforeach; ?>
</head>
<body class="<?php echo $currentPage === 'login' || $currentPage === 'registration' ? 'login-page' : ''; ?>">
    <div class="wrapper">
        <header class="container">
            <span class="logo">AGFT</span>
            <nav>
                <ul>
                    <?php foreach ($navLinks as $link):
                        $isActive = false;
                        if (($link['href'] === '/' && $currentPage === 'home') ||
                            ($link['href'] === '/login' && $currentPage === 'login') ||
                            ($link['href'] === '/registration' && $currentPage === 'registration')) {
                            $isActive = true;
                        }
                    ?>
                    <li class="<?php echo $isActive ? 'active' : ''; ?>">
                        <a href="<?php echo htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </header>

        <?php
        if (file_exists($contentFile)) {
            include $contentFile;
        } else {
            echo '<main><div class="container" style="text-align:center; padding:4rem 0;"><h1>404</h1><p>Сторінку не знайдено</p></div></main>';
        }
        ?>
    </div>

    <?php if ($currentPage !== '404'): ?>
    <footer>
        <div class="blocks container">
            <div>
                <span class="logo">AGFT</span>
                <p>All our customers are satisfied. Try it with your friend or loved one.</p>
            </div>
            <div>
                <h4>About us</h4>
                <ul>
                    <li>Games</li>
                    <li>Portfolio</li>
                    <li>Careers</li>
                    <li>Contact us</li>
                </ul>
            </div>
            <div>
                <h4>Contact us</h4>
                <p>Our company has been operating for many years, and we look forward to working with you.</p>
                <p>+3920410240</p>
            </div>
        </div>
        <hr>
        <p>Copyright 2024 AGFT All rights reserved</p>
    </footer>
    <?php endif; ?>

    <script src="./scripts/script.js"></script>
</body>
</html>