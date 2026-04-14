<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext\Internal\Detector;

use SuperKernel\RuntimeContext\Contract\RuntimeContextInterface;
use SuperKernel\RuntimeContext\Contract\RuntimeModeDetectorInterface;
use SuperKernel\RuntimeContext\Internal\Runtime\RuntimeContextSnapshot;
use SuperKernel\RuntimeContext\Internal\Runtime\RuntimeLocator;

/**
 * Detects regular CLI entry execution mode.
 */
final class CliRuntimeModeDetector implements RuntimeModeDetectorInterface
{
    /**
     * {@inheritDoc}
     */
    public function supports(): bool
    {
        return true;
    }

    /**
     * {@inheritDoc}
     */
    public function createContext(): RuntimeContextInterface
    {
        $entryPath = RuntimeLocator::detectEntryPath();
        $rootPath = RuntimeLocator::detectCliEntryRootPath($entryPath);

        return new RuntimeContextSnapshot(
            RuntimeContextInterface::MODE_CLI,
            $rootPath,
            $entryPath,
        );
    }
}
