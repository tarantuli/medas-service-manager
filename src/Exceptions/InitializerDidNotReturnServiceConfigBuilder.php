<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ServiceManager\Exceptions;

use Medas\Core\Exceptions\BaseException;

class InitializerDidNotReturnServiceConfigBuilder extends BaseException
{
    public function __construct(mixed $returnValue)
    {
        parent::__construct(get_debug_type($returnValue));
    }

    public function pattern(): string
    {
        return 'the initializer should return a ServiceConfigBuilder object, but returned a(n) %s';
    }
}
