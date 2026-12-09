<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Bottle $bottle */
/** @var \App\Models\Category[] $categories */
/** @var string[]|null $errors */

if ($bottle->id === null) {
    $title = 'Add bottle';
} else {
    $title = 'Edit bottle';
}
?>

<main class="container">
  <h1><?= $title ?></h1>

  <form class="form" method="post" action="<?= $link->url('collection.save') ?>">
    <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Csrf::token() ?>">
    <?php if (!empty($errors)) { ?>
      <ul class="form-error">
        <?php foreach ($errors as $error) { ?>
          <li><?= e($error) ?></li>
        <?php } ?>
      </ul>
    <?php } ?>

    <input type="hidden" name="id" value="<?= e($bottle->id) ?>">

    <div class="field">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" class="input" value="<?= e($bottle->name) ?>" maxlength="100" required>
    </div>

    <div class="field">
      <label for="producer">Producer</label>
      <input type="text" id="producer" name="producer" class="input" value="<?= e($bottle->producer) ?>" maxlength="100" required>
    </div>

    <div class="field">
      <label for="categoryId">Category</label>
      <select id="categoryId" name="categoryId" class="input" required>
        <?php foreach ($categories as $category) { ?>
          <option value="<?= $category->id ?>"<?= $category->id === $bottle->categoryId ? ' selected' : '' ?>><?= e($category->name) ?></option>
        <?php } ?>
      </select>
    </div>

    <div class="field">
      <label for="country">Country</label>
      <input type="text" id="country" name="country" class="input" value="<?= e($bottle->country ?? 'Slovensko') ?>" maxlength="50" required>
    </div>

    <div class="field">
      <label for="vintage">Vintage</label>
      <input type="number" id="vintage" name="vintage" class="input" value="<?= e($bottle->vintage) ?>" min="1900" max="<?= date('Y') ?>" required>
    </div>

    <div class="field">
      <label for="quantity">Quantity</label>
      <input type="number" id="quantity" name="quantity" class="input" value="<?= e($bottle->quantity ?? 1) ?>" min="0" max="9999" required>
    </div>

    <div class="field">
      <label for="location">Storage location</label>
      <input type="text" id="location" name="location" class="input" value="<?= e($bottle->location) ?>" maxlength="100" required>
    </div>

    <div class="field">
      <label for="rating">Rating</label>
      <select id="rating" name="rating" class="input">
        <option value="">Not rated yet</option>
        <?php for ($i = 1; $i <= 5; $i++) { ?>
          <option value="<?= $i ?>"<?= $i === $bottle->rating ? ' selected' : '' ?>><?= str_repeat('★', $i) ?></option>
        <?php } ?>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
    <a href="<?= $link->url('collection.index') ?>" class="btn">Cancel</a>
  </form>
</main>
