<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var string|null $message */
/** @var string|null $username */
?>

<main class="site-main">
  <div class="container">
    <h1 class="form-title">Prihlásenie</h1>

    <form class="bottle-form auth-form" method="post" action="<?= $link->url('auth.login') ?>">
      <?php if ($message) { ?>
        <p class="form-error"><?= e($message) ?></p>
      <?php } ?>

      <div class="field">
        <label for="username">Meno</label>
        <input type="text" id="username" name="username" class="input" value="<?= e($username) ?>" required autofocus>
      </div>

      <div class="field">
        <label for="password">Heslo</label>
        <input type="password" id="password" name="password" class="input" required>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Prihlásiť sa</button>
      </div>

      <p>Nemáš účet? <a href="<?= $link->url('auth.register') ?>" class="btn-link">Zaregistruj sa</a></p>
    </form>
  </div>
</main>
