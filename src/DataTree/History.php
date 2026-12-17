<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ServiceManager\DataTree;

/**
 * One write to a value in a `DataTree`: where it came from, and the value it set.
 */
readonly class History
{
    public function __construct(
        public string $source,
        public mixed  $value,
    )
    {
    }
}
