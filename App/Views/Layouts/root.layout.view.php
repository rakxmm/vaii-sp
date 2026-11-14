<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

// Pages implemented as controller actions; used for the main menu and the page title
$pages = [
    $link->url('home.index') => 'Úvod',
    $link->url('collection.index') => 'Moja zbierka',
    $link->url('note.index') => 'Poznámky',
];
$currentUrl = $link->url('index');
$pageTitle = $pages[$currentUrl] ?? null;
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle !== null ? e($pageTitle) . ' | ' : '' ?><?= App\Configuration::APP_NAME ?></title>
    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $link->asset('favicons/apple-touch-icon.png') ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $link->asset('favicons/favicon-32x32.png') ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $link->asset('favicons/favicon-16x16.png') ?>">
    <link rel="manifest" href="<?= $link->asset('favicons/site.webmanifest') ?>">
    <link rel="shortcut icon" href="<?= $link->asset('favicons/favicon.ico') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= $link->url('home.index') ?>">
            <span class="brand-logo" aria-hidden="true">LOGO</span>
            <span><?= App\Configuration::APP_NAME ?></span>
        </a>

        <input type="checkbox" id="nav-toggle" class="toggle-input" aria-label="Menu">
        <label for="nav-toggle" class="nav-toggle">&#9776;</label>

        <nav class="main-nav" aria-label="Hlavné menu">
            <ul>
                <?php foreach ($pages as $url => $label) { ?>
                    <li><a href="<?= e($url) ?>"<?= $url === $currentUrl ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
                <?php } ?>
                <li><a href="#">Udalosti</a></li>
                <li><a href="#">Správa <span class="badge">len správca</span></a></li>
            </ul>
        </nav>

        <details class="account">
            <summary>
                <span class="avatar" aria-hidden="true">MR</span>
                <span class="account-name">Matúš</span>
                <span class="chevron" aria-hidden="true">&#9662;</span>
            </summary>
            <ul class="dropdown">
                <li><a href="#">Môj profil</a></li>
                <li class="separator" aria-hidden="true"></li>
                <li><a href="#" class="danger">Odhlásiť sa</a></li>
            </ul>
        </details>
    </div>
</header>

<?= $contentHTML ?>

<footer class="site-footer">
    <div class="container footer-inner">
        <p>&copy; <?= date('Y') ?> <?= App\Configuration::APP_NAME ?></p>
        <nav aria-label="Doplnkové odkazy">
            <ul>
                <li><a href="#">O aplikácii</a></li>
                <li><a href="#">Kontakt</a></li>
                <li><a href="#">Podmienky používania</a></li>
            </ul>
        </nav>
    </div>
</footer>

</body>
</html>
