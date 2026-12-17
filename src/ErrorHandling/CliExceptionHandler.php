<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ServiceManager\ErrorHandling;

use Medas\Core\{Attributes\Service, Interfaces\ExceptionHandler, StringMaker};

/**
 * Exception handler for the command line: prints the stack trace, oldest call first, with the arguments of each call,
 * followed by the location and message of the exception.
 *
 * Long strings are cut off at 156 characters, arrays are printed as JSON, and objects as their class and object ID.
 *
 * @sideEffect Writes to `STDERR`.
 * @notFor Other environments than the command line. It returns `false` there, so other handlers get the exception.
 * @deprecated Use `CliExceptionPrinter` from medas-logging instead.
 */
#[Service]
readonly class CliExceptionHandler implements ExceptionHandler
{
    public function handleException(\Throwable $exception): bool
    {
        if (PHP_SAPI !== 'cli') {
            return false;
        }

        $this->printThrowable($exception);

        return true;
    }

    private function printThrowable(\Throwable $exception): void
    {
        foreach (array_reverse($exception->getTrace()) as $trace) {
            if (isset($trace['file'])) {
                fprintf(STDERR, "%s:%u\n", $trace['file'], $trace['line']);
            }
            else {
                fprintf(STDERR, "[main]\n");
            }

            if (isset($trace['class'])) {
                fprintf(STDERR, "  %s::%s()\n", $trace['class'], $trace['function']);

                try {
                    $parameters = new \ReflectionMethod(
                        $trace['class'],
                        $trace['function']
                    )->getParameters();
                }
                catch (\ReflectionException) {
                    $parameters = null;
                }
            }
            else {
                fprintf(STDERR, "  %s()\n", $trace['function']);

                $parameters = null;
            }

            foreach ($trace['args'] ?? [] as $index => $argument) {
                fprintf(
                    STDERR,
                    "    %s: ",
                    $parameters && array_key_exists($index, $parameters)
                        ? $parameters[$index]->name
                        : $index
                );

                if (is_array($argument)) {
                    try {
                        $argument = json_encode($argument, JSON_THROW_ON_ERROR);
                    }
                    catch (\Exception) {
                        $argument = "array (... cannot be serialized ...)";
                    }
                }

                $type = get_debug_type($argument);

                if (class_exists($type)) {
                    fprintf(STDERR, "%s[%u]\n", $type, spl_object_id($argument));
                }
                elseif (!is_scalar($argument)) {
                    fprintf(STDERR, "%s\n", $type);
                }
                elseif (is_string($argument) && mb_detect_encoding($argument, 'UTF-8')) {
                    fprintf(STDERR, "%s\n", mb_substr($argument, 0, 156));
                }
                else {
                    fprintf(STDERR, "%s\n", StringMaker::instance()->forceUtf8((string) $argument));
                }
            }

            fprintf(STDERR, "\n");
        }

        fprintf(
            STDERR,
            "\n%s:%u [%s]\n%s\n\n",
            $exception->getFile(),
            $exception->getLine(),
            $exception->getCode(),
            $exception->getMessage()
        );
    }
}
