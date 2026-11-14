<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Note[] $notes */
?>

<main class="site-main">
  <div class="container">
    <div class="subbar">
      <nav class="breadcrumbs" aria-label="Omrvinková navigácia">
        <ol>
          <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
          <li><span aria-current="page">Degustačné poznámky</span></li>
        </ol>
      </nav>
    </div>

    <div class="page-head">
      <div class="page-title">
        <h1>Degustačné poznámky</h1>
        <p>Spolu: <?= count($notes) ?></p>
      </div>
      <a href="<?= $link->url('note.add') ?>" class="btn btn-primary">+ Pridať poznámku</a>
    </div>

    <div class="table-wrap">
      <table class="bottle-table">
        <caption class="visually-hidden">Zoznam degustačných poznámok</caption>
        <thead>
          <tr>
            <th scope="col">Fľaša</th>
            <th scope="col">Dátum</th>
            <th scope="col">Chuť</th>
            <th scope="col">Hodí sa k</th>
            <th scope="col"><span class="visually-hidden">Akcie</span></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($notes as $note) { ?>
            <?php $bottle = $note->getBottle(); ?>
            <tr>
              <td>
                <a href="<?= $link->url('collection.edit', ['id' => $bottle->id]) ?>" class="bottle-name"><?= e($bottle->name) ?></a>
                <span class="bottle-producer"><?= e($bottle->producer) ?>, <?= e($bottle->vintage) ?></span>
              </td>
              <td data-label="Dátum"><?= date('j. n. Y', strtotime($note->date)) ?></td>
              <td data-label="Chuť"><?= e($note->taste) ?></td>
              <td data-label="Hodí sa k"><?= e($note->food) ?></td>
              <td class="cell-actions">
                <details class="row-menu" name="row-menu">
                  <summary aria-label="Akcie pre poznámku">&#8943;</summary>
                  <ul class="dropdown">
                    <li><a href="<?= $link->url('note.edit', ['id' => $note->id]) ?>">Upraviť</a></li>
                    <li class="separator" aria-hidden="true"></li>
                    <li>
                      <form method="post" action="<?= $link->url('note.delete') ?>" onsubmit="return confirm('Naozaj odstrániť túto poznámku?')">
                        <input type="hidden" name="id" value="<?= $note->id ?>">
                        <button type="submit" class="danger">Odstrániť</button>
                      </form>
                    </li>
                  </ul>
                </details>
              </td>
            </tr>
          <?php } ?>
          <?php if (count($notes) === 0) { ?>
            <tr>
              <td colspan="5">Zatiaľ tu nie sú žiadne poznámky.</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
