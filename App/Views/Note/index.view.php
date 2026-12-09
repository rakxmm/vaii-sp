<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Note[] $notes */
?>

<main class="container">
  <div class="page-head">
    <h1>Tasting notes</h1>
    <a href="<?= $link->url('note.add') ?>" class="btn btn-primary">+ Add note</a>
  </div>
  <p class="muted">Total: <?= count($notes) ?></p>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Bottle</th>
          <th>Date</th>
          <th>Taste</th>
          <th>Food pairing</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($notes as $note) { ?>
          <?php $bottle = $note->getBottle(); ?>
          <tr>
            <td>
              <a href="<?= $link->url('collection.edit', ['id' => $bottle->id]) ?>"><?= e($bottle->name) ?></a><br>
              <span class="muted"><?= e($bottle->producer) ?>, <?= e($bottle->vintage) ?></span>
            </td>
            <td><?= date('j. n. Y', strtotime($note->date)) ?></td>
            <td><?= e($note->taste) ?></td>
            <td><?= e($note->food) ?></td>
            <td class="actions">
              <a href="<?= $link->url('note.edit', ['id' => $note->id]) ?>">Edit</a>
              <form class="inline-form" method="post" action="<?= $link->url('note.delete') ?>" onsubmit="return confirm('Really delete this note?')">
                <input type="hidden" name="id" value="<?= $note->id ?>">
                <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Csrf::token() ?>">
                <button type="submit" class="btn-danger">Delete</button>
              </form>
            </td>
          </tr>
        <?php } ?>
        <?php if (count($notes) === 0) { ?>
          <tr>
            <td colspan="5">There are no notes yet.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</main>
