<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext\Internal\Detector;

use SuperKernel\RuntimeContext\Contract\RuntimeContextInterface;
use SuperKernel\RuntimeContext\Contract\RuntimeModeDetectorInterface;
use SuperKernel\RuntimeContext\Internal\Runtime\RuntimeContextSnapshot;
use SuperKernel\RuntimeContext\Internal\Runtime\RuntimeLocator;
use function getenv;

/**
 * Detects Composer script execution mode.
 */
final class ComposerRuntimeModeDetector implements RuntimeModeDetectorInterface
{
    /**
     * {@inheritDoc}
     */
    public function supports(): bool
    {
        foreach ([
                     'COMPOSER_BINARY',
                     'COMPOSER_VENDOR_DIR',
                     'COMPOSER_RUNTIME_BIN_DIR',
                     'COMPOSER_DEV_MODE',
                 ] as $key) {
            $value = getenv($key);

            if ($value !== false && $value !== '') {
                return true;
            }
        }

        return false;
    }

    /**
     * {@inheritDoc}
     */
    public function createContext(): RuntimeContextInterface
    {
        $entryPath = RuntimeLocator::detectEntryPath();
        $rootPath = RuntimeLocator::detectComposerScriptRootPath($entryPath);

        return new RuntimeContextSnapshot(
            RuntimeContextInterface::MODE_COMPOSER,
            $rootPath,
            $entryPath,
        );
    }
}
