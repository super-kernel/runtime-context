<?php

declare(strict_types=1);

namespace SuperKernelTests\RuntimeContext;

use Random\RandomException;
use SuperKernel\RuntimeContext\Contract\RuntimeContextInterface;
use SuperKernel\RuntimeContext\RuntimeContext;
use SuperKernelTests\RuntimeContext\Support\RuntimeContextTestCase;

final class RuntimeContextStaticEntryTest extends RuntimeContextTestCase
{
    /**
     * @return void
     * @throws RandomException
     */
    public function testGetContextCachesDetectedContextWithinTheCurrentProcess(): void
    {
        $root = $this->createTemporaryDirectory('static-entry-cache');
        $this->touchFile($root . '/composer.json', "{}\n");
        $_SERVER['SCRIPT_FILENAME'] = $root . '/bin/super-kernel.php';

        $first = RuntimeContext::getContext();
        $second = RuntimeContext::getContext();

        self::assertSame($first, $second);
        self::assertSame(RuntimeContextInterface::MODE_CLI, $first->mode());
        self::assertSame($root, $first->rootPath());
    }

    /**
     * @return void
     * @throws RandomException
     */
    public function testGetContextDetectsComposerScriptModeWhenComposerEnvironmentExists(): void
    {
        $root = $this->createTemporaryDirectory('static-entry-composer');
        $this->setEnvironmentVariable('COMPOSER_VENDOR_DIR', $root . '/vendor');
        $_SERVER['SCRIPT_FILENAME'] = $root . '/vendor/bin/super-kernel';

        $context = RuntimeContext::getContext();

        self::assertSame(RuntimeContextInterface::MODE_COMPOSER, $context->mode());
        self::assertSame($root, $context->rootPath());
        self::assertSame($root . '/vendor/bin/super-kernel', $context->entryPath());
    }
}
