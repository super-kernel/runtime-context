<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext\Contract;

use Stringable;

/**
 * Represents a path cursor constrained by the runtime root path.
 */
interface ScopedPathInterface extends Stringable
{
    /**
     * Returns the owning runtime context.
     */
    public function context(): RuntimeContextInterface;

    /**
     * Returns the absolute path.
     */
    public function absolute(): string;

    /**
     * Returns the path relative to the runtime root path.
     *
     * The runtime root path itself is represented as a single dot.
     */
    public function relative(): string;

    /**
     * Returns whether the current path is the runtime root path.
     */
    public function isRoot(): bool;

    /**
     * Enters one or more child segments.
     *
     * @throws RuntimeContextExceptionInterface
     */
    public function enter(string ...$segments): ScopedPathInterface;

    /**
     * Moves upward by the given number of levels.
     *
     * @throws RuntimeContextExceptionInterface
     */
    public function parent(int $levels = 1): ScopedPathInterface;

    /**
     * Resolves a relative path from the current path.
     *
     * @throws RuntimeContextExceptionInterface
     */
    public function resolve(string $relativePath): ScopedPathInterface;

    /**
     * Returns the absolute path as a string.
     */
    public function __toString(): string;
}
