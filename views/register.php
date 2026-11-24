<?php

/** @var App\Models\RegisterForm $model */
/** @var Okarabudka\PhpMvcCore\View $this */

use Okarabudka\PhpMvcCore\Form\Form;

$this->title = 'Register';

?>

<h1>Create an account</h1>

<?php $form = Form::begin('', 'post'); ?>
<?= $form->field($model, 'firstname') ?>
<?= $form->field($model, 'lastname') ?>
<?= $form->field($model, 'email') ?>
<?= $form->field($model, 'password')->passwordField() ?>
<?= $form->field($model, 'confirmPassword')->passwordField() ?>

<button type="submit" class="btn btn-primary">Submit</button>
<a href="/login" class="btn btn-link">I already have an account</a>

<?= Form::end() ?>
