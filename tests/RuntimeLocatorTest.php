<?php

declare(strict_types=1);

namespace SuperKernelTests\RuntimeContext;

use Random\RandomException;
use SuperKernel\RuntimeContext\Internal\Runtime\RuntimeLocator;
use SuperKernelTests\RuntimeContext\Support\RuntimeContextTestCase;
use function chdir;

final class RuntimeLocatorTest extends RuntimeContextTestCase
{
    /**
     * @return void
     * @throws RandomException
     */
    public function testAbsolutizeNormalizesRelativePathsAgainstCurrentWorkingDirectory(): void
    {
        $root = $this->createTemporaryDirectory('locator-absolutize');
        chdir($root);

        self::assertSame($root . '/bin/super-kernel.php', RuntimeLocator::absolutize('bin/./super-kernel.php'));
    }

    public function testDetectCliEntryRootPathFromVendorBinEntry(): void
    {
        self::assertSame(
            '/home/example/project',
            RuntimeLocator::detectCliEntryRootPath('/home/example/project/vendor/bin/super-kernel'),
        );
    }

    public function testDetectCliEntryRootPathFromBinEntry(): void
    {
        self::assertSame(
            '/home/example/project',
            RuntimeLocator::detectCliEntryRootPath('/home/example/project/bin/super-kernel.php'),
        );
    }

    /**
     * @return void
     * @throws RandomException
     */
    public function testDetectCliEntryRootPathUsesNearestComposerJsonWhenAvailable(): void
    {
        $root = $this->createTemporaryDirectory('locator-cli-composer-root');
        $this->touchFile($root . '/composer.json', "{}\n");
        $entryPath = $root . '/tools/dev/bin/super-kernel.php';

        self::assertSame($root, RuntimeLocator::detectCliEntryRootPath($entryPath));
    }

    /**
     * @return void
     * @throws RandomException
     */
    public function testDetectComposerScriptRootPathUsesCurrentWorkingDirectoryComposerJson(): void
    {
        $root = $this->createTemporaryDirectory('locator-composer-cwd');
        $this->touchFile($root . '/composer.json', "{}\n");
        chdir($root);

        self::assertSame(
            $root,
            RuntimeLocator::detectComposerScriptRootPath($root . '/vendor/bin/super-kernel'),
        );
    }

    /**
     * @return void
     * @throws RandomException
     */
    public function testDetectComposerScriptRootPathUsesComposerVendorDirectoryEnvironment(): void
    {
        $root = $this->createTemporaryDirectory('locator-composer-env');
        $this->setEnvironmentVariable('COMPOSER_VENDOR_DIR', $root . '/vendor');

        self::assertSame(
            $root,
            RuntimeLocator::detectComposerScriptRootPath($root . '/vendor/bin/super-kernel'),
        );
    }
}
