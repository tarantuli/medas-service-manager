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

class HistoryNotAvailableInDataTree extends BaseException
{
    public function __construct(string $index)
    {
        parent::__construct($index);
    }

    public function pattern(): string
    {
        return 'no history available for index %s: history is only recorded while the tree is built, not on a tree restored from cache';
    }
}
