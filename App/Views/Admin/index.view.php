<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User[] $users */
?>

<main class="container">
  <div class="page-head">
    <h1>Users</h1>
    <a href="<?= $link->url('admin.add') ?>" class="btn btn-primary">+ Add user</a>
  </div>
  <p class="muted">Total: <?= count($users) ?></p>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Username</th>
          <th>Role</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $account) { ?>
          <tr>
            <td><?= e($account->username) ?></td>
            <td>
              <?php if ($account->isAdmin()) { ?>
                administrator
              <?php } else { ?>
                user
              <?php } ?>
            </td>
            <td class="actions">
              <a href="<?= $link->url('admin.edit', ['id' => $account->id]) ?>">Edit</a>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</main>
