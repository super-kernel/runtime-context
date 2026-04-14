<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext\Internal\Runtime;

use SuperKernel\RuntimeContext\Contract\RuntimeContextInterface;
use SuperKernel\RuntimeContext\Contract\ScopedPathInterface;
use SuperKernel\RuntimeContext\Internal\Path\PathHelper;
use SuperKernel\RuntimeContext\Internal\Path\ScopedPath;

/**
 * Stores an immutable runtime context snapshot.
 */
final readonly class RuntimeContextSnapshot implements RuntimeContextInterface
{
    private string $rootPath;

    private string $entryPath;

    public function __construct(
        private string $mode,
        string         $rootPath,
        string         $entryPath,
    )
    {
        $this->rootPath = PathHelper::normalizeAbsolutePath($rootPath);
        $this->entryPath = PathHelper::normalizeAbsolutePath($entryPath);
    }

    /**
     * {@inheritDoc}
     */
    public function mode(): string
    {
        return $this->mode;
    }

    /**
     * {@inheritDoc}
     */
    public function rootPath(): string
    {
        return $this->rootPath;
    }

    /**
     * {@inheritDoc}
     */
    public function entryPath(): string
    {
        return $this->entryPath;
    }

    /**
     * {@inheritDoc}
     */
    public function root(): ScopedPathInterface
    {
        return new ScopedPath($this, '.');
    }

    /**
     * {@inheritDoc}
     */
    public function path(string $relativePath = '.'): ScopedPathInterface
    {
        return $this->root()->resolve($relativePath);
    }
}
