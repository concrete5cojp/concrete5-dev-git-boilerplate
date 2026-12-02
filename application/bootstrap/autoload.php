<?php

defined('C5_EXECUTE') or die('Access Denied.');

/*
 * ----------------------------------------------------------------------------
 * Load the Composer autoloader from the project root (vendor/), which also
 * provides the Concrete core libraries installed into concrete/.
 * ----------------------------------------------------------------------------
 */
$vendorAutoload = DIR_BASE . '/vendor/autoload.php';
if (!is_file($vendorAutoload)) {
    echo 'Third party libraries not installed. Run "composer install" in the project root.';
    die(1);
}
require_once $vendorAutoload;

/*
 * ----------------------------------------------------------------------------
 * Load environment variables from .env, if present. Variables that are
 * already set in the process environment (for example by Docker Compose)
 * take precedence over values in the file.
 * ----------------------------------------------------------------------------
 */
$envFile = DIR_BASE . '/.env';
if (is_file($envFile)) {
    (new \Symfony\Component\Dotenv\Dotenv())->usePutenv()->load($envFile);
}
