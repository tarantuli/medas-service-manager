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

/**
 * @deprecated Not used anymore.
 */
class ClassDependsOnUnknownClass extends BaseException
{
    public function __construct(string $sourceClass, string $dependsOn)
    {
        parent::__construct($sourceClass, $dependsOn);
    }

    public function pattern(): string
    {
        return 'class %s depends on unknown class %s';
    }
}
