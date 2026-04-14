<?php

declare(strict_types=1);

namespace SuperKernelTests\RuntimeContext;

use SuperKernel\RuntimeContext\Contract\RuntimeContextExceptionInterface;
use SuperKernel\RuntimeContext\Exception\PathBoundaryViolationException;
use SuperKernelTests\RuntimeContext\Support\RuntimeContextTestCase;

final class ScopedPathBoundaryTest extends RuntimeContextTestCase
{
    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testResolveThrowsWhenPathEscapesRuntimeRoot(): void
    {
        $this->expectException(PathBoundaryViolationException::class);
        $this->expectExceptionMessage('Cannot resolve path above the runtime root path.');

        $this->createSnapshot()->root()->resolve('../outside');
    }

    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testParentThrowsWhenMovingAboveRuntimeRoot(): void
    {
        $this->expectException(PathBoundaryViolationException::class);
        $this->expectExceptionMessage('Cannot move above the runtime root path.');

        $this->createSnapshot()->root()->parent();
    }

    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testParentThrowsWhenNestedPathMovesAboveRuntimeRoot(): void
    {
        $this->expectException(PathBoundaryViolationException::class);
        $this->expectExceptionMessage('Cannot move above the runtime root path.');

        $this->createSnapshot()->path('vendor/package')->parent(3);
    }
}
