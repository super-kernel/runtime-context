<?php

declare(strict_types=1);

namespace SuperKernelTests\RuntimeContext;

use SuperKernel\RuntimeContext\Contract\RuntimeContextExceptionInterface;
use SuperKernelTests\RuntimeContext\Support\RuntimeContextTestCase;

final class ScopedPathNavigationTest extends RuntimeContextTestCase
{
    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testEnterResolveParentAndStringConversionWorkWithinRuntimeRoot(): void
    {
        $context = $this->createSnapshot();

        $path = $context
            ->root()
            ->enter('vendor', 'package-name', 'src')
            ->resolve('../config/./packages')
            ->parent();

        self::assertFalse($path->isRoot());
        self::assertSame('vendor/package-name/config', $path->relative());
        self::assertSame('/home/example/project/vendor/package-name/config', $path->absolute());
        self::assertSame('/home/example/project/vendor/package-name/config', (string)$path);
        self::assertSame($context->rootPath(), $path->context()->rootPath());
    }

    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testPathResolvesFromRuntimeRoot(): void
    {
        $context = $this->createSnapshot();
        $path = $context->path('bin/../config/packages');

        self::assertSame('config/packages', $path->relative());
        self::assertSame('/home/example/project/config/packages', $path->absolute());
    }
}
