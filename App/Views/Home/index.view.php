<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
?>

<main class="container">
  <h1>Welcome to Cellar Sommelier</h1>
  <p>
    Do you keep wine or spirits at home and can never remember which bottle you already opened,
    what you liked or what food it went with? Cellar Sommelier keeps all of it in one place.
  </p>

  <section>
    <h2>What you can do</h2>
    <ul>
      <li><strong>Keep track of your collection</strong>: add bottles with their producer, vintage, quantity and where they are stored.</li>
      <li><strong>Find a bottle quickly</strong>: search, filter by category or country and sort the table.</li>
      <li><strong>Rate your bottles</strong>: change the rating right in the table, without reloading the page.</li>
      <li><strong>Write tasting notes</strong>: remember how a bottle tasted and which food it suited.</li>
    </ul>
  </section>

  <section>
    <?php if ($user->isLoggedIn()) { ?>
      <h2>Welcome back, <?= e($user->getName()) ?></h2>
      <p>
        <a href="<?= $link->url('collection.index') ?>" class="btn btn-primary">Open my collection</a>
        <a href="<?= $link->url('collection.add') ?>" class="btn">Add a bottle</a>
      </p>
    <?php } else { ?>
      <h2>Get started</h2>
      <p>Create a free account and add your first bottle. Your collection is visible only to you.</p>
      <p>
        <a href="<?= $link->url('auth.register') ?>" class="btn btn-primary">Sign up</a>
        <a href="<?= $link->url('auth.login') ?>" class="btn">Log in</a>
      </p>
    <?php } ?>
  </section>
</main>
