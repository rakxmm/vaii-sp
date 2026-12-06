<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User[] $users */
?>

<main class="site-main">
  <div class="container">
    <div class="subbar">
      <nav class="breadcrumbs" aria-label="Omrvinková navigácia">
        <ol>
          <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
          <li><span aria-current="page">Správa</span></li>
        </ol>
      </nav>
    </div>

    <div class="page-head">
      <div class="page-title">
        <h1>Používatelia</h1>
        <p>Spolu: <?= count($users) ?></p>
      </div>
    </div>

    <div class="table-wrap">
      <table class="bottle-table">
        <caption class="visually-hidden">Zoznam používateľov</caption>
        <thead>
          <tr>
            <th scope="col">Meno</th>
            <th scope="col">Rola</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $account) { ?>
            <tr>
              <td><?= e($account->username) ?></td>
              <td data-label="Rola"><?= $account->isAdmin() ? 'správca' : 'používateľ' ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
