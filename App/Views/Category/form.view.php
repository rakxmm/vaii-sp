<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Category $category */
/** @var string[]|null $errors */

if ($category->id === null) {
    $title = 'Add category';
} else {
    $title = 'Edit category';
}
?>

<main class="container">
  <h1><?= $title ?></h1>

  <form class="form" method="post" action="<?= $link->url('category.save') ?>">
    <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Csrf::token() ?>">
    <?php if (!empty($errors)) { ?>
      <ul class="form-error">
        <?php foreach ($errors as $error) { ?>
          <li><?= e($error) ?></li>
        <?php } ?>
      </ul>
    <?php } ?>

    <input type="hidden" name="id" value="<?= e($category->id) ?>">

    <div class="field">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" class="input" value="<?= e($category->name) ?>" maxlength="50" required>
    </div>

    <div class="field">
      <label for="description">Description</label>
      <textarea id="description" name="description" class="input" rows="3" maxlength="255" required><?= e($category->description) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
    <a href="<?= $link->url('category.index') ?>" class="btn">Cancel</a>
  </form>
</main>
