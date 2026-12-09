<?php

/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="container">
  <div class="page-head">
    <h1>My collection</h1>
    <a href="<?= $link->url('collection.add') ?>" class="btn btn-primary">+ Add bottle</a>
  </div>

  <!-- Filters, table and pages. JavaScript replaces the content of this element with a new list loaded by AJAX -->
  <div id="bottle-list">
    <?php require __DIR__ . '/list.view.php'; ?>
  </div>
</main>

<script src="<?= $link->asset('js/collection.js') ?>"></script>
