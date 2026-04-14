<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext\Internal\Path;

use SuperKernel\RuntimeContext\Contract\RuntimeContextInterface;
use SuperKernel\RuntimeContext\Contract\ScopedPathInterface;

final readonly class ScopedPath implements ScopedPathInterface
{
    private string $relativePath;

    public function __construct(
        private RuntimeContextInterface $context,
        string $relativePath,
    ) {
        $this->relativePath = PathHelper::normalizeStoredRelativePath($relativePath);
    }

    /**
     * {@inheritDoc}
     */
    public function context(): RuntimeContextInterface
    {
        return $this->context;
    }

    /**
     * {@inheritDoc}
     */
    public function absolute(): string
    {
        return PathHelper::absoluteFromRoot($this->context->rootPath(), $this->relativePath);
    }

    /**
     * {@inheritDoc}
     */
    public function relative(): string
    {
        return $this->relativePath;
    }

    /**
     * {@inheritDoc}
     */
    public function isRoot(): bool
    {
        return $this->relativePath === '.';
    }

    /**
     * {@inheritDoc}
     */
    public function enter(string ...$segments): self
    {
        return new self($this->context, PathHelper::enter($this->relativePath, ...$segments));
    }

    /**
     * {@inheritDoc}
     */
    public function parent(int $levels = 1): self
    {
        return new self($this->context, PathHelper::parent($this->relativePath, $levels));
    }

    /**
     * {@inheritDoc}
     */
    public function resolve(string $relativePath): self
    {
        return new self($this->context, PathHelper::resolveRelative($this->relativePath, $relativePath));
    }

    /**
     * {@inheritDoc}
     */
    public function __toString(): string
    {
        return $this->absolute();
    }
}
