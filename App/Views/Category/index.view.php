<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Category[] $categories */
/** @var string|null $message */
?>

<main class="container">
  <div class="page-head">
    <h1>Categories</h1>
    <a href="<?= $link->url('category.add') ?>" class="btn btn-primary">+ Add category</a>
  </div>

  <?php if (!empty($message)) { ?>
    <p class="form-error"><?= e($message) ?></p>
  <?php } ?>

  <p class="muted">Total: <?= count($categories) ?></p>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Description</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $category) { ?>
          <tr>
            <td><?= e($category->name) ?></td>
            <td><?= e($category->description) ?></td>
            <td class="actions">
              <a href="<?= $link->url('category.edit', ['id' => $category->id]) ?>">Edit</a>
              <form class="inline-form" method="post" action="<?= $link->url('category.delete') ?>" onsubmit="return confirm('Really delete this category?')">
                <input type="hidden" name="id" value="<?= $category->id ?>">
                <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Csrf::token() ?>">
                <button type="submit" class="btn-danger">Delete</button>
              </form>
            </td>
          </tr>
        <?php } ?>
        <?php if (count($categories) === 0) { ?>
          <tr>
            <td colspan="3">There are no categories yet.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</main>
