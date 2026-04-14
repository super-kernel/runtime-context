<?php

declare(strict_types=1);

namespace SuperKernelTests\RuntimeContext;

use SuperKernel\RuntimeContext\Contract\RuntimeContextExceptionInterface;
use SuperKernel\RuntimeContext\Contract\RuntimeContextInterface;
use SuperKernelTests\RuntimeContext\Support\RuntimeContextTestCase;

final class RuntimeContextSnapshotTest extends RuntimeContextTestCase
{
    public function testSnapshotExposesModeRootAndEntryPaths(): void
    {
        $context = $this->createSnapshot(
            RuntimeContextInterface::MODE_COMPOSER,
            '/home/example/project',
            '/home/example/project/vendor/bin/super-kernel',
        );

        self::assertSame(RuntimeContextInterface::MODE_COMPOSER, $context->mode());
        self::assertSame('/home/example/project', $context->rootPath());
        self::assertSame('/home/example/project/vendor/bin/super-kernel', $context->entryPath());
    }

    public function testRootPathCursorRepresentsRuntimeRoot(): void
    {
        $context = $this->createSnapshot();
        $root = $context->root();

        self::assertTrue($root->isRoot());
        self::assertSame('.', $root->relative());
        self::assertSame('/home/example/project', $root->absolute());
        self::assertSame('/home/example/project', (string)$root);
    }

    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testPathDotReturnsARootEquivalentScopedPath(): void
    {
        $context = $this->createSnapshot();

        self::assertTrue($context->path()->isRoot());
        self::assertSame($context->root()->absolute(), $context->path()->absolute());
        self::assertSame($context->root()->relative(), $context->path()->relative());
    }
}
