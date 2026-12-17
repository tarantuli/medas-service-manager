<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ServiceManager;

use Medas\Core\Environment;

/**
 * The configuration `ServiceManager` needs at runtime, produced by `ServiceConfigBuilder`. It holds plain data only,
 * no bootstrap machinery, so it can be serialized and cached.
 *
 * @see ServiceConfigBuilder
 */
readonly class ServiceConfig
{
    public function __construct(
        public string                 $objectInstantiatorClass,
        public string                 $errorPolicy,
        public Environment            $environment,
        public Mapping\ServiceMapping $mapping,
        public array                  $packageClasses,
        public array                  $manualBindings,
        public array                  $parameterResolvers,
        public array                  $argumentProcessors,
        public array                  $exceptionHandlers,
    )
    {
    }
}
