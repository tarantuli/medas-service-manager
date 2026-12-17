<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

chdir(__DIR__);

require_once __DIR__ . '/vendor/autoload.php';

// The tests here need no service manager. The ones that need a running one, which also needs an object instantiator,
// are in medas-di-tests, so this package doesn't require medas-object-instantiator.
