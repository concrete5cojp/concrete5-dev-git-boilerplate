<?php

/*
 * Application overrides for Concrete CMS. Values set here are merged over the
 * defaults in concrete/config/concrete.php.
 */

return [
    'updates' => [
        // Core is upgraded through Composer, so the dashboard must not offer to replace it.
        'skip_core' => true,
    ],
];
