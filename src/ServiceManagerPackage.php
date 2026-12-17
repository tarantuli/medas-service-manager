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

use Medas\Core\{AsSingleton, BasePackage, CorePackage};

class ServiceManagerPackage extends BasePackage
{
    use AsSingleton;

    public function dependencies(): array
    {
        return [
            CorePackage::instance(),
        ];
    }

    public function sourceDirectory(): string
    {
        return __DIR__;
    }

    /**
     * Primes the caches and registers the cache directories, see `CachePrimer`.
     */
    public function postInstall(): void
    {
        new CachePrimer(medas()->serviceManager(), service(Cache\CacheManager::class))->prime();
    }
}
