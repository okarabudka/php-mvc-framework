<?php

/** @var App\Models\LoginForm $model */
/** @var Okarabudka\PhpMvcCore\View $this */

use Okarabudka\PhpMvcCore\Form\Form;

$this->title = 'Login';

?>

<h1>Login</h1>

<?php $form = Form::begin('', 'post'); ?>
<?= $form->field($model, 'email') ?>
<?= $form->field($model, 'password')->passwordField() ?>

<button type="submit" class="btn btn-primary">Submit</button>
<a href="/register" class="btn btn-link">Create an account</a>

<?= Form::end() ?>
