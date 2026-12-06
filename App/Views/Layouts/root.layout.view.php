<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

// Pages implemented as controller actions; used for the main menu and the page title.
// The menu shows only pages the user may open (access itself is checked in the controllers).
$pages = [$link->url('home.index') => 'Úvod'];
if ($user->isLoggedIn()) {
    $pages[$link->url('collection.index')] = 'Moja zbierka';
    $pages[$link->url('note.index')] = 'Poznámky';
    if ($user->isAdmin()) {
        $pages[$link->url('admin.index')] = 'Správa';
    }
}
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
            </ul>
        </nav>

        <?php if ($user->isLoggedIn()) { ?>
            <details class="account">
                <summary>
                    <span class="avatar" aria-hidden="true"><?= e(mb_substr($user->getName(), 0, 1)) ?></span>
                    <span class="account-name"><?= e($user->getName()) ?></span>
                    <span class="chevron" aria-hidden="true">&#9662;</span>
                </summary>
                <ul class="dropdown">
                    <li>
                        <form method="post" action="<?= $link->url('auth.logout') ?>">
                            <button type="submit" class="danger">Odhlásiť sa</button>
                        </form>
                    </li>
                </ul>
            </details>
        <?php } else { ?>
            <div class="account account-links">
                <a href="<?= $link->url('auth.login') ?>" class="btn">Prihlásiť sa</a>
                <a href="<?= $link->url('auth.register') ?>" class="btn btn-primary">Registrovať</a>
            </div>
        <?php } ?>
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
