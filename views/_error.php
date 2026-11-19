<?php

/** @var Throwable $exception */
/** @var Okarabudka\PhpMvcCore\View $this */

use Okarabudka\PhpMvcCore\Exception\HttpException;

$this->title = 'Error';
// Internal error messages can contain SQL or paths, so only HTTP errors show theirs.
$code = $exception instanceof HttpException ? $exception->getCode() : 500;
$message = $exception instanceof HttpException ? $exception->getMessage() : 'Something went wrong';

?>

<h1><?= $code ?> - <?= htmlspecialchars($message) ?></h1>
