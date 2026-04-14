<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext\Internal\Detector;

use Phar;
use SuperKernel\RuntimeContext\Contract\RuntimeContextInterface;
use SuperKernel\RuntimeContext\Contract\RuntimeModeDetectorInterface;
use SuperKernel\RuntimeContext\Internal\Runtime\RuntimeContextSnapshot;
use SuperKernel\RuntimeContext\Internal\Runtime\RuntimeLocator;
use function extension_loaded;
use function str_starts_with;

/**
 * Detects phar execution mode.
 */
final class PharRuntimeModeDetector implements RuntimeModeDetectorInterface
{
    /**
     * {@inheritDoc}
     */
    public function supports(): bool
    {
        if (!extension_loaded('phar')) {
            return false;
        }

        return Phar::running(false) !== '';
    }

    /**
     * {@inheritDoc}
     */
    public function createContext(): RuntimeContextInterface
    {
        $rootPath = RuntimeLocator::detectPharRootPath();
        $entryPath = RuntimeLocator::detectEntryPath();

        if (!str_starts_with($entryPath, 'phar://')) {
            $entryPath = $rootPath;
        }

        return new RuntimeContextSnapshot(
            RuntimeContextInterface::MODE_PHAR,
            $rootPath,
            $entryPath,
        );
    }
}
