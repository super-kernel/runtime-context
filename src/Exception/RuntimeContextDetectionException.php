<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext\Exception;

use RuntimeException;
use SuperKernel\RuntimeContext\Contract\RuntimeContextExceptionInterface;

/**
 * Thrown when the current runtime context cannot be detected.
 */
final class RuntimeContextDetectionException extends RuntimeException implements RuntimeContextExceptionInterface
{
}
