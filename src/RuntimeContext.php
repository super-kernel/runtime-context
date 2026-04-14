<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext;

use SuperKernel\RuntimeContext\Contract\RuntimeContextInterface;
use SuperKernel\RuntimeContext\Contract\RuntimeModeDetectorInterface;
use SuperKernel\RuntimeContext\Exception\RuntimeContextDetectionException;
use SuperKernel\RuntimeContext\Internal\Detector\CliRuntimeModeDetector;
use SuperKernel\RuntimeContext\Internal\Detector\ComposerRuntimeModeDetector;
use SuperKernel\RuntimeContext\Internal\Detector\PharRuntimeModeDetector;

/**
 * Provides the static entry point for retrieving the current runtime context.
 */
final class RuntimeContext
{
    private static null|RuntimeContextInterface $context = null;

    /**
     * Returns the current runtime context.
     */
    public static function getContext(): RuntimeContextInterface
    {
        return self::$context ??= self::detect();
    }

    /**
     * Returns the internal detector chain.
     *
     * @return list<RuntimeModeDetectorInterface>
     */
    private static function detectors(): array
    {
        return [
            new PharRuntimeModeDetector(),
            new ComposerRuntimeModeDetector(),
            new CliRuntimeModeDetector(),
        ];
    }

    /**
     * Detects the current runtime context.
     */
    private static function detect(): RuntimeContextInterface
    {
        foreach (self::detectors() as $detector) {
            if ($detector->supports()) {
                return $detector->createContext();
            }
        }

        throw new RuntimeContextDetectionException('Unable to detect the current runtime context.');
    }
}
