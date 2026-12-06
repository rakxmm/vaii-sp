<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var string|null $message */
/** @var string|null $username */
?>

<main class="site-main">
  <div class="container">
    <h1 class="form-title">Registrácia</h1>

    <form class="bottle-form auth-form" method="post" action="<?= $link->url('auth.register') ?>">
      <?php if ($message) { ?>
        <p class="form-error"><?= e($message) ?></p>
      <?php } ?>

      <div class="field">
        <label for="username">Meno</label>
        <input type="text" id="username" name="username" class="input" value="<?= e($username) ?>" maxlength="50" required autofocus>
      </div>

      <div class="field">
        <label for="password">Heslo</label>
        <input type="password" id="password" name="password" class="input" required>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Zaregistrovať sa</button>
      </div>

      <p>Už máš účet? <a href="<?= $link->url('auth.login') ?>" class="btn-link">Prihlás sa</a></p>
    </form>
  </div>
</main>
