<?php

/** @var App\Models\User $user */
/** @var Okarabudka\PhpMvcCore\View $this */

$this->title = 'Profile';

?>

<h1>Profile</h1>

<dl class="row">
    <dt class="col-sm-2">Name</dt>
    <dd class="col-sm-10"><?= htmlspecialchars($user->getDisplayName()) ?></dd>
    <dt class="col-sm-2">Email</dt>
    <dd class="col-sm-10"><?= htmlspecialchars($user->email) ?></dd>
</dl>
