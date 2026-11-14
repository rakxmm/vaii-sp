<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Note $note */
/** @var \App\Models\Bottle[] $bottles */

$title = $note->id === null ? 'Pridať poznámku' : 'Upraviť poznámku';
?>

<main class="site-main">
  <div class="container">
    <div class="subbar">
      <nav class="breadcrumbs" aria-label="Omrvinková navigácia">
        <ol>
          <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
          <li><a href="<?= $link->url('note.index') ?>">Degustačné poznámky</a></li>
          <li><span aria-current="page"><?= $title ?></span></li>
        </ol>
      </nav>
    </div>

    <h1 class="form-title"><?= $title ?></h1>

    <form class="bottle-form" method="post" action="<?= $link->url('note.save') ?>">
      <input type="hidden" name="id" value="<?= e($note->id) ?>">

      <div class="field">
        <label for="bottleId">Fľaša</label>
        <select id="bottleId" name="bottleId" class="select" required>
          <option value="">Vyber fľašu</option>
          <?php foreach ($bottles as $bottle) { ?>
            <option value="<?= $bottle->id ?>"<?= $bottle->id === $note->bottleId ? ' selected' : '' ?>>
              <?= e($bottle->name) ?> (<?= e($bottle->vintage) ?>)
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="field">
        <label for="date">Dátum ochutnania</label>
        <input type="date" id="date" name="date" class="input" value="<?= e($note->date) ?>" required>
      </div>

      <div class="field field-wide">
        <label for="taste">Chuť</label>
        <textarea id="taste" name="taste" class="input" rows="4" maxlength="500" required><?= e($note->taste) ?></textarea>
      </div>

      <div class="field field-wide">
        <label for="food">Hodí sa k jedlu</label>
        <input type="text" id="food" name="food" class="input" value="<?= e($note->food) ?>" maxlength="100" required>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Uložiť</button>
        <a href="<?= $link->url('note.index') ?>" class="btn">Zrušiť</a>
      </div>
    </form>
  </div>
</main>
