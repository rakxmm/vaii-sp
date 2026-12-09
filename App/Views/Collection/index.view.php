<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Bottle[] $bottles */
/** @var \App\Models\Category[] $categories */

// Countries for the filter are taken from the bottles in the collection, each only once
$countries = [];
foreach ($bottles as $bottle) {
    if (!in_array($bottle->country, $countries)) {
        $countries[] = $bottle->country;
    }
}
sort($countries);
?>

<main class="container">
  <div class="page-head">
    <h1>My collection</h1>
    <a href="<?= $link->url('collection.add') ?>" class="btn btn-primary">+ Add bottle</a>
  </div>
  <p id="bottle-count" class="muted">Total: <?= count($bottles) ?></p>

  <div class="collection-layout">
    <aside class="filters">
      <div class="field">
        <label for="search">Search</label>
        <input type="search" id="search" class="input" placeholder="Name or producer">
      </div>

      <div class="field">
        <label for="country">Country</label>
        <select id="country" class="input">
          <option value="">All countries</option>
          <?php foreach ($countries as $country) { ?>
            <option><?= e($country) ?></option>
          <?php } ?>
        </select>
      </div>

      <strong>Category</strong>
      <ul class="category-list">
        <li><a href="#" data-category="" aria-current="true">All</a></li>
        <?php foreach ($categories as $category) { ?>
          <li><a href="#" data-category="<?= $category->id ?>" title="<?= e($category->description) ?>"><?= e($category->name) ?></a></li>
        <?php } ?>
      </ul>

      <button type="button" class="btn filters-reset">Reset filters</button>
    </aside>

    <div class="collection table-wrap">
      <table>
        <thead>
          <tr>
            <th><button type="button" class="sort-btn" data-sort="name">Name</button></th>
            <th class="hide-mobile">Category</th>
            <th>Country</th>
            <th><button type="button" class="sort-btn" data-sort="vintage">Vintage</button></th>
            <th><button type="button" class="sort-btn" data-sort="quantity">Quantity</button></th>
            <th class="hide-mobile">Storage location</th>
            <th><button type="button" class="sort-btn" data-sort="rating">Rating</button></th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($bottles as $bottle) { ?>
            <tr class="bottle-row"
              data-name="<?= e($bottle->name) ?>"
              data-producer="<?= e($bottle->producer) ?>"
              data-category="<?= $bottle->categoryId ?>"
              data-country="<?= e($bottle->country) ?>"
              data-vintage="<?= e($bottle->vintage) ?>"
              data-quantity="<?= e($bottle->quantity) ?>"
              data-rating="<?= e($bottle->rating ?? 0) ?>">
              <td>
                <a href="<?= $link->url('collection.edit', ['id' => $bottle->id]) ?>"><?= e($bottle->name) ?></a><br>
                <span class="muted"><?= e($bottle->producer) ?></span>
              </td>
              <td class="hide-mobile"><?= e($bottle->getCategory()->name) ?></td>
              <td><?= e($bottle->country) ?></td>
              <td><?= e($bottle->vintage) ?></td>
              <td><?= e($bottle->quantity) ?></td>
              <td class="hide-mobile"><?= e($bottle->location) ?></td>
              <td>
                <select class="rating-select" aria-label="Rating" data-id="<?= $bottle->id ?>" data-url="<?= $link->url('collection.rate') ?>">
                  <option value="">not rated yet</option>
                  <?php for ($i = 1; $i <= 5; $i++) { ?>
                    <option value="<?= $i ?>"<?= $i === $bottle->rating ? ' selected' : '' ?>><?= str_repeat('★', $i) ?></option>
                  <?php } ?>
                </select>
              </td>
              <td class="actions">
                <a href="<?= $link->url('collection.edit', ['id' => $bottle->id]) ?>">Edit</a>
                <a href="<?= $link->url('note.add', ['bottleId' => $bottle->id]) ?>">Note</a>
                <form class="inline-form delete-form" method="post" action="<?= $link->url('collection.delete') ?>">
                  <input type="hidden" name="id" value="<?= $bottle->id ?>">
                  <button type="submit" class="btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          <?php } ?>
          <?php if (count($bottles) === 0) { ?>
            <tr>
              <td colspan="8">The collection is empty.</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<script src="<?= $link->asset('js/collection.js') ?>"></script>
