<?php

declare(strict_types=1);

namespace SuperKernelTests\RuntimeContext;

use SuperKernel\RuntimeContext\Contract\RuntimeContextExceptionInterface;
use SuperKernel\RuntimeContext\Exception\InvalidPathException;
use SuperKernelTests\RuntimeContext\Support\RuntimeContextTestCase;

final class ScopedPathInvalidInputTest extends RuntimeContextTestCase
{
    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testEnterRejectsParentReferenceSegment(): void
    {
        $this->expectException(InvalidPathException::class);
        $this->expectExceptionMessage('Invalid path segment "..".');

        $this->createSnapshot()->root()->enter('..');
    }

    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testEnterRejectsCurrentDirectorySegment(): void
    {
        $this->expectException(InvalidPathException::class);
        $this->expectExceptionMessage('Invalid path segment ".".');

        $this->createSnapshot()->root()->enter('.');
    }

    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testEnterRejectsNestedSegment(): void
    {
        $this->expectException(InvalidPathException::class);
        $this->expectExceptionMessage('Path segment "vendor/package" must be a single segment.');

        $this->createSnapshot()->root()->enter('vendor/package');
    }

    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testEnterRejectsAbsoluteSegment(): void
    {
        $this->expectException(InvalidPathException::class);
        $this->expectExceptionMessage('Absolute path segment "/vendor" is not allowed.');

        $this->createSnapshot()->root()->enter('/vendor');
    }

    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testParentRejectsNonPositiveLevelCount(): void
    {
        $this->expectException(InvalidPathException::class);
        $this->expectExceptionMessage('Parent levels must be greater than 0.');

        $this->createSnapshot()->root()->parent(0);
    }

    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testResolveRejectsAbsolutePath(): void
    {
        $this->expectException(InvalidPathException::class);
        $this->expectExceptionMessage('Absolute path "/etc/passwd" is not allowed.');

        $this->createSnapshot()->root()->resolve('/etc/passwd');
    }

    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testResolveRejectsEmptyRelativePath(): void
    {
        $this->expectException(InvalidPathException::class);
        $this->expectExceptionMessage('Relative path must not be empty.');

        $this->createSnapshot()->root()->resolve('');
    }

    /**
     * @return void
     * @throws RuntimeContextExceptionInterface
     */
    public function testPathRejectsEmptySegments(): void
    {
        $this->expectException(InvalidPathException::class);
        $this->expectExceptionMessage('Relative path "foo//bar" contains an empty segment.');

        $this->createSnapshot()->path('foo//bar');
    }
}
