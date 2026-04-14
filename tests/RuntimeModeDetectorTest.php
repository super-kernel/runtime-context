<?php

declare(strict_types=1);

namespace SuperKernelTests\RuntimeContext;

use Random\RandomException;
use SuperKernel\RuntimeContext\Contract\RuntimeContextInterface;
use SuperKernel\RuntimeContext\Internal\Detector\CliRuntimeModeDetector;
use SuperKernel\RuntimeContext\Internal\Detector\ComposerRuntimeModeDetector;
use SuperKernel\RuntimeContext\Internal\Detector\PharRuntimeModeDetector;
use SuperKernelTests\RuntimeContext\Support\RuntimeContextTestCase;

final class RuntimeModeDetectorTest extends RuntimeContextTestCase
{
    public function testComposerScriptDetectorSupportsComposerEnvironment(): void
    {
        $this->setEnvironmentVariable('COMPOSER_BINARY', '/usr/bin/composer');

        self::assertTrue(new ComposerRuntimeModeDetector()->supports());
    }

    public function testComposerScriptDetectorDoesNotSupportWithoutComposerEnvironment(): void
    {
        self::assertFalse(new ComposerRuntimeModeDetector()->supports());
    }

    public function testCliEntryDetectorAlwaysSupports(): void
    {
        self::assertTrue(new CliRuntimeModeDetector()->supports());
    }

    public function testPharDetectorIsNotSupportedOutsidePharExecution(): void
    {
        self::assertFalse(new PharRuntimeModeDetector()->supports());
    }

    /**
     * @return void
     * @throws RandomException
     */
    public function testComposerScriptDetectorCreatesComposerContext(): void
    {
        $root = $this->createTemporaryDirectory('detector-composer-context');
        $this->setEnvironmentVariable('COMPOSER_VENDOR_DIR', $root . '/vendor');
        $_SERVER['SCRIPT_FILENAME'] = $root . '/vendor/bin/super-kernel';

        $context = new ComposerRuntimeModeDetector()->createContext();

        self::assertSame(RuntimeContextInterface::MODE_COMPOSER, $context->mode());
        self::assertSame($root, $context->rootPath());
        self::assertSame($root . '/vendor/bin/super-kernel', $context->entryPath());
    }

    /**
     * @return void
     * @throws RandomException
     */
    public function testCliEntryDetectorCreatesCliContext(): void
    {
        $root = $this->createTemporaryDirectory('detector-cli-context');
        $this->touchFile($root . '/composer.json', "{}\n");
        $_SERVER['SCRIPT_FILENAME'] = $root . '/bin/super-kernel.php';

        $context = new CliRuntimeModeDetector()->createContext();

        self::assertSame(RuntimeContextInterface::MODE_CLI, $context->mode());
        self::assertSame($root, $context->rootPath());
        self::assertSame($root . '/bin/super-kernel.php', $context->entryPath());
    }
}
