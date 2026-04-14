<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext\Contract;

/**
 * Defines an internal runtime mode detector.
 */
interface RuntimeModeDetectorInterface
{
    /**
     * Returns whether the detector supports the current runtime environment.
     */
    public function supports(): bool;

    /**
     * Creates the runtime context for the current environment.
     */
    public function createContext(): RuntimeContextInterface;
}
