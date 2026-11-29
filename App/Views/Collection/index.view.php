<?php

use App\Models\Bottle;

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Bottle[] $bottles */

// Countries for the filter are taken from the bottles in the collection
$countries = array_unique(array_map(fn($bottle) => $bottle->country, $bottles));
sort($countries);
?>

<main class="site-main site-main--app">
  <div class="collection-layout">

    <input type="checkbox" id="filters-toggle" class="toggle-input">
    <label for="filters-toggle" class="filters-toggle btn">Filtre</label>

    <aside class="filters" aria-label="Filtre zbierky">
      <form role="search" action="#">
        <label for="search" class="visually-hidden">Hľadať názov alebo výrobcu</label>
        <input type="search" id="search" class="input" placeholder="Hľadať názov alebo výrobcu">
      </form>

      <section class="filter-group">
        <h2>Kategória</h2>
        <ul class="category-list">
          <li><a href="#" data-category="" aria-current="true">Všetky</a></li>
          <?php foreach (Bottle::CATEGORIES as $category) { ?>
            <li><a href="#" data-category="<?= e($category) ?>"><?= e($category) ?></a></li>
          <?php } ?>
        </ul>
      </section>

      <section class="filter-group">
        <h2><label for="country">Krajina</label></h2>
        <select id="country" class="select">
          <option value="">Všetky krajiny</option>
          <?php foreach ($countries as $country) { ?>
            <option><?= e($country) ?></option>
          <?php } ?>
        </select>
      </section>

      <button type="button" class="btn-link filters-reset">Zrušiť filtre</button>
    </aside>

    <section class="collection" aria-labelledby="collection-title">
      <nav class="breadcrumbs" aria-label="Omrvinková navigácia">
        <ol>
          <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
          <li><span aria-current="page">Moja zbierka</span></li>
        </ol>
      </nav>

      <div class="page-head">
        <div class="page-title">
          <h1 id="collection-title">Moja zbierka</h1>
          <p id="bottle-count">Spolu: <?= count($bottles) ?></p>
        </div>
        <a href="<?= $link->url('collection.add') ?>" class="btn btn-primary">+ Pridať fľašu</a>
      </div>

      <div class="table-wrap">
        <table class="bottle-table">
          <caption class="visually-hidden">Zoznam fliaš v zbierke</caption>
          <thead>
            <tr>
              <th scope="col"><button type="button" data-sort="name">Názov</button></th>
              <th scope="col" class="col-category">Kategória</th>
              <th scope="col">Krajina</th>
              <th scope="col"><button type="button" data-sort="vintage">Ročník</button></th>
              <th scope="col"><button type="button" data-sort="quantity">Kusov</button></th>
              <th scope="col">Kde je uložená</th>
              <th scope="col"><button type="button" data-sort="rating">Hodnotenie</button></th>
              <th scope="col"><span class="visually-hidden">Akcie</span></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bottles as $bottle) { ?>
              <tr class="bottle-row"
                data-name="<?= e($bottle->name) ?>"
                data-producer="<?= e($bottle->producer) ?>"
                data-category="<?= e($bottle->category) ?>"
                data-country="<?= e($bottle->country) ?>"
                data-vintage="<?= e($bottle->vintage) ?>"
                data-quantity="<?= e($bottle->quantity) ?>"
                data-rating="<?= e($bottle->rating ?? 0) ?>">
                <td>
                  <a href="<?= $link->url('collection.edit', ['id' => $bottle->id]) ?>" class="bottle-name"><?= e($bottle->name) ?></a>
                  <span class="bottle-producer"><?= e($bottle->producer) ?></span>
                </td>
                <td class="col-category" data-label="Kategória"><?= e($bottle->category) ?></td>
                <td data-label="Krajina"><?= e($bottle->country) ?></td>
                <td data-label="Ročník"><?= e($bottle->vintage) ?></td>
                <td data-label="Kusov"><?= e($bottle->quantity) ?></td>
                <td data-label="Kde je uložená"><?= e($bottle->location) ?></td>
                <td data-label="Hodnotenie">
                  <?php if ($bottle->rating) { ?>
                    <span class="rating" title="<?= $bottle->rating ?> z 5"><span class="is-on"><?= str_repeat('★', $bottle->rating) ?></span><?= str_repeat('★', 5 - $bottle->rating) ?></span>
                  <?php } else { ?>
                    <span class="rating-empty">zatiaľ nehodnotené</span>
                  <?php } ?>
                </td>
                <td class="cell-actions">
                  <details class="row-menu" name="row-menu">
                    <summary aria-label="Akcie pre fľašu <?= e($bottle->name) ?>">&#8943;</summary>
                    <ul class="dropdown">
                      <li><a href="<?= $link->url('collection.edit', ['id' => $bottle->id]) ?>">Upraviť</a></li>
                      <li><a href="<?= $link->url('note.add', ['bottleId' => $bottle->id]) ?>">Pridať poznámku</a></li>
                      <li class="separator" aria-hidden="true"></li>
                      <li>
                        <form method="post" action="<?= $link->url('collection.delete') ?>" onsubmit="return confirm('Naozaj odstrániť túto fľašu aj s jej poznámkami?')">
                          <input type="hidden" name="id" value="<?= $bottle->id ?>">
                          <button type="submit" class="danger">Odstrániť</button>
                        </form>
                      </li>
                    </ul>
                  </details>
                </td>
              </tr>
            <?php } ?>
            <?php if (count($bottles) === 0) { ?>
              <tr>
                <td colspan="8">Zbierka je zatiaľ prázdna.</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </section>

  </div>
</main>

<script src="<?= $link->asset('js/collection.js') ?>"></script>