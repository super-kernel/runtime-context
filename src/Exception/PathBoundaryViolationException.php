<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext\Exception;

use OutOfBoundsException;
use SuperKernel\RuntimeContext\Contract\RuntimeContextExceptionInterface;

/**
 * Thrown when a path navigation operation crosses the runtime root boundary.
 */
final class PathBoundaryViolationException extends OutOfBoundsException implements RuntimeContextExceptionInterface
{
}
