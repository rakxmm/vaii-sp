<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var string|null $message */
/** @var string|null $username */
?>

<main class="container">
  <h1>Sign up</h1>

  <form class="form" method="post" action="<?= $link->url('auth.register') ?>">
    <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Csrf::token() ?>">
    <?php if ($message) { ?>
      <p class="form-error"><?= e($message) ?></p>
    <?php } ?>

    <div class="field">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" class="input" value="<?= e($username) ?>" minlength="3" maxlength="50" required autofocus>
    </div>

    <div class="field">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" class="input" minlength="6" maxlength="100" required>
    </div>

    <button type="submit" class="btn btn-primary">Sign up</button>

    <p>Already have an account? <a href="<?= $link->url('auth.login') ?>">Log in</a></p>
  </form>
</main>
