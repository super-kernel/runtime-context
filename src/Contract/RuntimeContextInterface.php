<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext\Contract;

/**
 * Describes the current runtime context.
 */
interface RuntimeContextInterface
{
    /**
     * Composer script runtime mode.
     */
    public const string MODE_COMPOSER = 'composer';

    /**
     * Phar runtime mode.
     */
    public const string MODE_PHAR = 'phar';

    /**
     * CLI entry runtime mode.
     */
    public const string MODE_CLI = 'cli';

    /**
     * Returns the current runtime mode.
     *
     * @return self::MODE_*
     */
    public function mode(): string;

    /**
     * Returns the absolute runtime root path.
     */
    public function rootPath(): string;

    /**
     * Returns the absolute entry path.
     */
    public function entryPath(): string;

    /**
     * Returns a scoped path cursor pointing to the runtime root path.
     */
    public function root(): ScopedPathInterface;

    /**
     * Resolves a relative path from the runtime root path.
     *
     * @throws RuntimeContextExceptionInterface
     */
    public function path(string $relativePath = '.'): ScopedPathInterface;
}
