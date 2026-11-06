<?php

use App\Models\Bottle;

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Bottle $bottle */

$title = $bottle->id === null ? 'Pridať fľašu' : 'Upraviť fľašu';
?>

<main class="site-main">
  <div class="container">
    <div class="subbar">
      <nav class="breadcrumbs" aria-label="Omrvinková navigácia">
        <ol>
          <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
          <li><a href="<?= $link->url('collection.index') ?>">Moja zbierka</a></li>
          <li><span aria-current="page"><?= $title ?></span></li>
        </ol>
      </nav>
    </div>

    <h1 class="form-title"><?= $title ?></h1>

    <form class="bottle-form" method="post" action="<?= $link->url('collection.save') ?>">
      <input type="hidden" name="id" value="<?= e($bottle->id) ?>">

      <div class="field">
        <label for="name">Názov</label>
        <input type="text" id="name" name="name" class="input" value="<?= e($bottle->name) ?>" maxlength="100" required>
      </div>

      <div class="field">
        <label for="producer">Výrobca</label>
        <input type="text" id="producer" name="producer" class="input" value="<?= e($bottle->producer) ?>" maxlength="100" required>
      </div>

      <div class="field">
        <label for="category">Kategória</label>
        <select id="category" name="category" class="select">
          <?php foreach (Bottle::CATEGORIES as $category) { ?>
            <option<?= $category === $bottle->category ? ' selected' : '' ?>><?= e($category) ?></option>
          <?php } ?>
        </select>
      </div>

      <div class="field">
        <label for="country">Krajina</label>
        <input type="text" id="country" name="country" class="input" value="<?= e($bottle->country ?? 'Slovensko') ?>" maxlength="50" required>
      </div>

      <div class="field">
        <label for="vintage">Ročník</label>
        <input type="number" id="vintage" name="vintage" class="input" value="<?= e($bottle->vintage) ?>" min="1900" max="2100" required>
      </div>

      <div class="field">
        <label for="quantity">Počet kusov</label>
        <input type="number" id="quantity" name="quantity" class="input" value="<?= e($bottle->quantity ?? 1) ?>" min="0" required>
      </div>

      <div class="field">
        <label for="location">Kde je uložená</label>
        <input type="text" id="location" name="location" class="input" value="<?= e($bottle->location) ?>" maxlength="100" required>
      </div>

      <div class="field">
        <label for="rating">Hodnotenie</label>
        <select id="rating" name="rating" class="select">
          <option value="">Zatiaľ nehodnotené</option>
          <?php for ($i = 1; $i <= 5; $i++) { ?>
            <option value="<?= $i ?>"<?= $i === $bottle->rating ? ' selected' : '' ?>><?= str_repeat('★', $i) ?></option>
          <?php } ?>
        </select>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Uložiť</button>
        <a href="<?= $link->url('collection.index') ?>" class="btn">Zrušiť</a>
      </div>
    </form>
  </div>
</main>
