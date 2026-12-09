<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Note $note */
/** @var \App\Models\Bottle[] $bottles */
/** @var string[]|null $errors */

if ($note->id === null) {
    $title = 'Add note';
} else {
    $title = 'Edit note';
}
?>

<main class="container">
  <h1><?= $title ?></h1>

  <form class="form" method="post" action="<?= $link->url('note.save') ?>">
    <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Csrf::token() ?>">
    <?php if (!empty($errors)) { ?>
      <ul class="form-error">
        <?php foreach ($errors as $error) { ?>
          <li><?= e($error) ?></li>
        <?php } ?>
      </ul>
    <?php } ?>

    <input type="hidden" name="id" value="<?= e($note->id) ?>">

    <div class="field">
      <label for="bottleId">Bottle</label>
      <select id="bottleId" name="bottleId" class="input" required>
        <option value="">Choose a bottle</option>
        <?php foreach ($bottles as $bottle) { ?>
          <option value="<?= $bottle->id ?>"<?= $bottle->id === $note->bottleId ? ' selected' : '' ?>>
            <?= e($bottle->name) ?> (<?= e($bottle->vintage) ?>)
          </option>
        <?php } ?>
      </select>
    </div>

    <div class="field">
      <label for="date">Tasting date</label>
      <input type="date" id="date" name="date" class="input" value="<?= e($note->date) ?>" max="<?= date('Y-m-d') ?>" required>
    </div>

    <div class="field">
      <label for="taste">Taste</label>
      <textarea id="taste" name="taste" class="input" rows="4" maxlength="500" required><?= e($note->taste) ?></textarea>
    </div>

    <div class="field">
      <label for="food">Food pairing</label>
      <input type="text" id="food" name="food" class="input" value="<?= e($note->food) ?>" maxlength="100" required>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
    <a href="<?= $link->url('note.index') ?>" class="btn">Cancel</a>
  </form>
</main>
