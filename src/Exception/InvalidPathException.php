<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext\Exception;

use InvalidArgumentException;
use SuperKernel\RuntimeContext\Contract\RuntimeContextExceptionInterface;

/**
 * Thrown when a provided path or path segment is invalid.
 */
final class InvalidPathException extends InvalidArgumentException implements RuntimeContextExceptionInterface
{
}
