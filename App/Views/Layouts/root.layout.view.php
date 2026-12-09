<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF token for AJAX requests that do not send a whole form -->
    <meta name="csrf-token" content="<?= \App\Helpers\Csrf::token() ?>">
    <title><?= App\Configuration::APP_NAME ?></title>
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
    <a class="brand" href="<?= $link->url('home.index') ?>"><?= App\Configuration::APP_NAME ?></a>

    <ul class="nav">
        <li><a class="nav-link" href="<?= $link->url('home.index') ?>">Home</a></li>
        <?php if ($user->isLoggedIn()) { ?>
            <li><a class="nav-link" href="<?= $link->url('collection.index') ?>">My collection</a></li>
            <li><a class="nav-link" href="<?= $link->url('note.index') ?>">Notes</a></li>
            <?php if ($user->isAdmin()) { ?>
                <li><a class="nav-link" href="<?= $link->url('category.index') ?>">Categories</a></li>
                <li><a class="nav-link" href="<?= $link->url('admin.index') ?>">Administration</a></li>
            <?php } ?>
        <?php } ?>
    </ul>

    <?php if ($user->isLoggedIn()) { ?>
        <form class="account" method="post" action="<?= $link->url('auth.logout') ?>">
            <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Csrf::token() ?>">
            <span><?= e($user->getName()) ?></span>
            <button type="submit" class="btn">Log out</button>
        </form>
    <?php } else { ?>
        <div class="account">
            <a href="<?= $link->url('auth.login') ?>" class="btn">Log in</a>
            <a href="<?= $link->url('auth.register') ?>" class="btn">Sign up</a>
        </div>
    <?php } ?>
</header>

<?= $contentHTML ?>

<footer class="site-footer">
    &copy; <?= date('Y') ?> <?= App\Configuration::APP_NAME ?>
</footer>

</body>
</html>
