<?php

/** @var App\Models\ContactForm $model */
/** @var Okarabudka\PhpMvcCore\View $this */

use Okarabudka\PhpMvcCore\Form\Form;

$this->title = 'Contacts';

?>

<h1>Contact us</h1>

<?php $form = Form::begin('', 'post'); ?>
<?= $form->field($model, 'subject') ?>
<?= $form->field($model, 'email') ?>
<?= $form->textareaField($model, 'body') ?>

<button type="submit" class="btn btn-primary">Submit</button>

<?= Form::end() ?>
