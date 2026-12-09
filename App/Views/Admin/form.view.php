<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User $account */
/** @var string[]|null $errors */

if ($account->id === null) {
    $title = 'Add user';
} else {
    $title = 'Edit user';
}
?>

<main class="container">
  <h1><?= $title ?></h1>

  <form class="form" method="post" action="<?= $link->url('admin.save') ?>">
    <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Csrf::token() ?>">
    <?php if (!empty($errors)) { ?>
      <ul class="form-error">
        <?php foreach ($errors as $error) { ?>
          <li><?= e($error) ?></li>
        <?php } ?>
      </ul>
    <?php } ?>

    <input type="hidden" name="id" value="<?= e($account->id) ?>">

    <div class="field">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" class="input" value="<?= e($account->username) ?>" minlength="3" maxlength="50" required>
    </div>

    <div class="field">
      <label for="password">Password</label>
      <?php if ($account->id === null) { ?>
        <input type="password" id="password" name="password" class="input" minlength="6" maxlength="100" required>
      <?php } else { ?>
        <input type="password" id="password" name="password" class="input" minlength="6" maxlength="100">
        <span class="muted">Leave empty to keep the current password.</span>
      <?php } ?>
    </div>

    <div class="field">
      <label for="role">Role</label>
      <select id="role" name="role" class="input" required>
        <option value="user"<?= $account->role === 'user' ? ' selected' : '' ?>>user</option>
        <option value="admin"<?= $account->role === 'admin' ? ' selected' : '' ?>>administrator</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
    <a href="<?= $link->url('admin.index') ?>" class="btn">Cancel</a>
  </form>
</main>
