<?php

declare(strict_types=1);

chdir(__DIR__);

require_once __DIR__ . '/vendor/autoload.php';

// The tests here need no service manager. The ones that need a running one, which also needs an object instantiator,
// are in medas-di-tests, so this package doesn't require medas-object-instantiator.
