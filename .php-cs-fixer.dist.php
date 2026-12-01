<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

// Only the PHP files maintained in this repository are checked. Concrete CMS
// core (concrete/), Composer dependencies (vendor/), generated files written
// by the installer and the stock Concrete bootstrap files are not listed here.
$finder = Finder::create()
    ->in(__DIR__ . '/tests')
    ->append([
        __DIR__ . '/application/bootstrap/autoload.php',
        __DIR__ . '/application/config/concrete.php',
        __DIR__ . '/application/config/live.database.php',
        __DIR__ . '/.php-cs-fixer.dist.php',
    ])
    ->name('*.php')
    ->ignoreDotFiles(true)
    ->ignoreVCSIgnored(true);

return (new Config())
    ->setRiskyAllowed(false)
    ->setRules([
        '@PSR12' => true,
        '@PHP82Migration' => true,
        'array_syntax' => ['syntax' => 'short'],
        'no_unused_imports' => true,
        'ordered_imports' => ['sort_algorithm' => 'alpha'],
        'single_quote' => true,
    ])
    ->setFinder($finder);
