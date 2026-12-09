<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */
/** @var \App\Models\Bottle[] $bottles */
/** @var \App\Models\Category[] $categories */
/** @var string[] $countries */
/** @var string $search */
/** @var string $country */
/** @var int $category */
/** @var string $sort */
/** @var string $dir */
/** @var int $total */
/** @var int $page */
/** @var int $pages */
/** @var bool|null $ajax */

// When the list is loaded by AJAX, only this part is sent back, without the page layout (header, footer)
if (!empty($ajax)) {
    $view->setLayout(null);
}

// Clicking the column that is already sorted reverses the order, any other column starts ascending
if ($dir === 'asc') {
    $otherDir = 'desc';
    $arrow = '▲';
} else {
    $otherDir = 'asc';
    $arrow = '▼';
}

$sortColumns = [
    'name' => 'Name',
    'vintage' => 'Vintage',
    'quantity' => 'Quantity',
    'rating' => 'Rating'
];
$sortLinks = [];
foreach ($sortColumns as $column => $label) {
    $newDir = 'asc';
    if ($column === $sort) {
        $newDir = $otherDir;
        $label .= ' ' . $arrow;
    }
    // The last argument "true" keeps the current filters in the link; a new sort starts on page 1
    $url = $link->url('collection.index', ['sort' => $column, 'dir' => $newDir, 'page' => null], false, true);
    $sortLinks[$column] = '<a href="' . e($url) . '">' . e($label) . '</a>';
}
?>

<p class="muted">Found: <?= $total ?></p>

<div class="collection-layout">
  <form class="filters" method="get" action="">
    <!-- The form sends its fields in the URL, so the controller and action must be sent too -->
    <input type="hidden" name="c" value="collection">
    <input type="hidden" name="sort" value="<?= e($sort) ?>">
    <input type="hidden" name="dir" value="<?= e($dir) ?>">

    <div class="field">
      <label for="search">Search</label>
      <input type="search" id="search" name="search" class="input" value="<?= e($search) ?>" placeholder="Name or producer">
    </div>

    <div class="field">
      <label for="country">Country</label>
      <select id="country" name="country" class="input auto-submit">
        <option value="">All countries</option>
        <?php foreach ($countries as $item) { ?>
          <option<?= $item === $country ? ' selected' : '' ?>><?= e($item) ?></option>
        <?php } ?>
      </select>
    </div>

    <div class="field">
      <label for="category">Category</label>
      <select id="category" name="category" class="input auto-submit">
        <option value="">All categories</option>
        <?php foreach ($categories as $item) { ?>
          <option value="<?= $item->id ?>"<?= $item->id === $category ? ' selected' : '' ?>><?= e($item->name) ?></option>
        <?php } ?>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Filter</button>
    <a href="<?= $link->url('collection.index') ?>" class="btn ajax-link">Reset filters</a>
  </form>

  <div class="collection">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th><?= $sortLinks['name'] ?></th>
            <th class="hide-mobile">Category</th>
            <th>Country</th>
            <th><?= $sortLinks['vintage'] ?></th>
            <th><?= $sortLinks['quantity'] ?></th>
            <th class="hide-mobile">Storage location</th>
            <th><?= $sortLinks['rating'] ?></th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($bottles as $bottle) { ?>
            <tr>
              <td>
                <?php if ($bottle->photo !== null) { ?>
                  <img src="<?= e(\App\Helpers\Photo::url($bottle->photo)) ?>" alt="" class="bottle-thumb">
                <?php } ?>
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
                  <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Csrf::token() ?>">
                  <button type="submit" class="btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          <?php } ?>
          <?php if (count($bottles) === 0) { ?>
            <tr>
              <td colspan="8">No bottles found.</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

    <?php if ($pages > 1) { ?>
      <nav aria-label="Pages">
        <ul class="pagination">
          <!-- Previous and Next are always shown (inactive on the first/last page), so the numbers stay in the middle -->
          <?php if ($page > 1) { ?>
            <li><a href="<?= $link->url('collection.index', ['page' => $page - 1], false, true) ?>" class="page-step">Previous</a></li>
          <?php } else { ?>
            <li><span class="page-step disabled">Previous</span></li>
          <?php } ?>
          <?php for ($i = 1; $i <= $pages; $i++) { ?>
            <li><a href="<?= $link->url('collection.index', ['page' => $i], false, true) ?>"<?= $i === $page ? ' aria-current="page"' : '' ?>><?= $i ?></a></li>
          <?php } ?>
          <?php if ($page < $pages) { ?>
            <li><a href="<?= $link->url('collection.index', ['page' => $page + 1], false, true) ?>" class="page-step">Next</a></li>
          <?php } else { ?>
            <li><span class="page-step disabled">Next</span></li>
          <?php } ?>
        </ul>
      </nav>
    <?php } ?>
  </div>
</div>
