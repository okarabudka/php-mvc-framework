<?php

declare(strict_types=1);

$finder = (new PhpCsFixer\Finder())
    ->in([__DIR__ . '/app', __DIR__ . '/migrations', __DIR__ . '/tests'])
    ->append([
        __FILE__,
        __DIR__ . '/bootstrap.php',
        __DIR__ . '/migrations.php',
        __DIR__ . '/routes.php',
        __DIR__ . '/seed.php',
        __DIR__ . '/public/index.php',
    ]);

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PER-CS' => true,
        'declare_strict_types' => true,
        'no_unused_imports' => true,
        'ordered_imports' => true,
        'single_quote' => true,
    ])
    ->setFinder($finder);
